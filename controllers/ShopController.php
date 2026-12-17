<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\City;
use App\Models\Province;
use App\Providers\View;
use App\Providers\Auth;

class ShopController
{
    private function uploadImage(array $file): string
    {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE ||
            $file['error'] === UPLOAD_ERR_FORM_SIZE) {

            throw new \InvalidArgumentException(
                "L'image dépasse la taille maximale de 5 Mo."
            );
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {

            throw new \InvalidArgumentException(
                "Erreur de téléversement de l'image."
            );
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException("L'image dépasse 5 Mo.");
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType]) ||
            !getimagesize($file['tmp_name'])) {
            throw new \InvalidArgumentException("Le format de l'image est invalide.");
        }

        $extension = $allowedTypes[$mimeType];

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $directory = dirname(__DIR__) . '/public/images/uploads/';

        if (!move_uploaded_file(
            $file['tmp_name'],
            $directory . $fileName
        )) {
            throw new \Exception("Impossible de téléverser l'image.");
        }

        return '/public/images/uploads/' . $fileName;
    }

    public function show(array $data = [])
    {
        $id = (int)($data['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {
            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        $images = $shopModel->selectImages($id);

        $reviews = $shopModel->selectReviews($id);

        $productModel = new Product;
        $products = $productModel->selectByShop($id);

        $isFavorite = false;

        if (isset($_SESSION['user_id'])) {

            $favoriteModel = new Favorite;

            $isFavorite = $favoriteModel->isFavorite(
                (int)$_SESSION['user_id'],
                $id
            );
        }

        return View::render('shop/show', [
            'shop' => $shop,
            'images' => $images,
            'reviews' => $reviews,
            'isFavorite' => $isFavorite,
            'products' => $products
        ]);
    }

    public function owned()
    {

        Auth::privilege('owner');

        $ownerId = (int)$_SESSION['user_id'];

        $shopModel = new Shop;

        $shops = $shopModel->selectByOwner($ownerId);

        foreach ($shops as &$shop) {

            $shop['address'] = $shop['address'] . ', ' . $shop['city'];

            $shop['images'] = [
                [
                    'image_url' => $shop['image_url']
                ]
            ];

            $shop['categories'] = [];
        }

        unset($shop);

        return View::render('shop/owned', [
            'shops' => $shops
        ]);
    }

    public function create()
    {

        Auth::privilege('owner');

        $provinceModel = new Province;
        $cityModel = new City;

        $provinces = $provinceModel->select('name');
        $cities = $cityModel->select('name');

        return View::render('shop/create', [
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function store(array $data)
    {

        Auth::privilege('owner');

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $address = trim($data['address'] ?? '');
        $postalCode = trim($data['postal_code'] ?? '');

        $cityId = (int)($data['city_id'] ?? 0);
        $provinceId = (int)($data['province_id'] ?? 0);
        $images = $data['images'] ?? [];

        $files = $_FILES['image_files'] ?? [];
        $uploadedImages = [];

        if (!is_array($images)) {
            http_response_code(422);
            echo "Les images sont invalides.";
            return;
        }

        $validImages = [];
        $pendingFiles = [];

        for ($index = 0; $index < 3; $index++) {

            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

            if ($error !== UPLOAD_ERR_NO_FILE) {

                $pendingFiles[$index] = [
                    'error' => $error,
                    'size' => $files['size'][$index],
                    'tmp_name' => $files['tmp_name'][$index]
                ];

                continue;
            }

            $image = $images[$index] ?? '';

            if (!is_string($image)) {
                http_response_code(422);
                echo "L'image est invalide.";
                return;
            }

            $image = trim($image);

            if ($image === '') {
                continue;
            }

            $isValidUrl = filter_var($image, FILTER_VALIDATE_URL) &&
                in_array(parse_url($image, PHP_URL_SCHEME), ['http', 'https']);

            $isLocalImage = preg_match(
                '~^/public/images/(?:uploads/)?[\p{L}0-9_-]+\.(jpg|jpeg|png|webp|gif)$~iu',
                $image
            );

            if (mb_strlen($image) > 255 ||
                (!$isValidUrl && !$isLocalImage)) {

                http_response_code(422);
                echo "L'URL de l'image est invalide.";
                return;
            }

            $validImages[$index] = $image;
        }

        $imageCount = count($validImages) + count($pendingFiles);

        if ($imageCount < 1 || $imageCount > 3) {
            http_response_code(422);
            echo "Vous devez ajouter entre une et trois images.";
            return;
        }

        if ($name === '' || $address === '') {

            http_response_code(422);

            echo "Le nom et l'adresse sont obligatoires.";

            return;
        }

        if (mb_strlen($name) > 200 ||
            mb_strlen($address) > 100 ||
            mb_strlen($postalCode) > 15) {

            http_response_code(422);

            echo "Un champ dépasse la longueur autorisée.";

            return;
        }

        $cityModel = new City;

        if (!$cityModel->belongsToProvince($cityId, $provinceId)) {

            http_response_code(422);

            echo "La ville sélectionnée ne correspond pas à la province.";

            return;
        }

        $shopModel = new Shop;

        $newShop = [
            'name' => $name,
            'description' => $description,
            'address' => $address,
            'postal_code' => $postalCode,
            'owner_id' => (int)$_SESSION['user_id'],
            'city_id' => $cityId
        ];

        try {

        foreach ($pendingFiles as $index => $file) {

            $imagePath = $this->uploadImage($file);

            $uploadedImages[] = $imagePath;

            $validImages[$index] = $imagePath;
        }

        ksort($validImages);

        $validImages = array_values($validImages);

        $shopModel->beginTransaction();

        $shopId = $shopModel->insert($newShop);

            if (!$shopId) {
                throw new \Exception("Impossible d'ajouter la crèmerie.");
            }

            $sql = "INSERT INTO shop_images (image_url, position, shop_id)
            VALUES (:image_url, :position, :shop_id)";

            $stmt = $shopModel->prepare($sql);

            foreach ($validImages as $index => $image) {

                $stmt->bindValue(':image_url', $image);

                $stmt->bindValue(':position', $index + 1, \PDO::PARAM_INT);

                $stmt->bindValue(':shop_id', (int)$shopId, \PDO::PARAM_INT);

                if (!$stmt->execute()) {
                    throw new \Exception("Impossible d'ajouter l'image.");
                }
            }

            $shopModel->commit();

            header('Location: ' . BASE . '/shops/owned');

            exit;

    } catch (\Exception $e) {

        if ($shopModel->inTransaction()) {
            $shopModel->rollBack();
        }

        foreach ($uploadedImages as $imagePath) {

            $filePath = dirname(__DIR__) . $imagePath;

            if (is_file($filePath)) {
                unlink($filePath);
            }
        }

            if ($e instanceof \InvalidArgumentException) {

                http_response_code(422);

                echo $e->getMessage();

                return;
            }

            http_response_code(500);

            echo "Impossible d'ajouter la crèmerie et ses images.";
    }
    }


    public function edit(array $data = [])
    {

        Auth::privilege('owner');

        $id = (int)($data['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);

            echo "Crèmerie introuvable.";

            return;
        }

        if ((int)$shop['owner_id'] !== (int)$_SESSION['user_id']) {

            http_response_code(403);

            echo "Vous ne pouvez pas modifier cette crèmerie.";

            return;
        }

        $provinceModel = new Province;
        $cityModel = new City;

        $provinces = $provinceModel->select('name');
        $cities = $cityModel->select('name');

        $images = $shopModel->selectImages($id);

        return View::render('shop/edit', [
            'shop' => $shop,
            'provinces' => $provinces,
            'cities' => $cities,
            'images' => $images
        ]);
    }

    public function update(array $data, array $params)
    {

        Auth::privilege('owner');

        $id = (int)($params['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);
            echo "Crèmerie introuvable.";
            return;
        }

        if ((int)$shop['owner_id'] !== (int)$_SESSION['user_id']) {

            http_response_code(403);
            echo "Vous ne pouvez pas modifier cette crèmerie.";
            return;
        }

        $name = trim($data['name'] ?? '');
        $description = trim($data['description'] ?? '');
        $address = trim($data['address'] ?? '');
        $postalCode = trim($data['postal_code'] ?? '');

        $cityId = (int)($data['city_id'] ?? 0);
        $provinceId = (int)($data['province_id'] ?? 0);

        $images = $data['images'] ?? [];

        $files = $_FILES['image_files'] ?? [];
        $uploadedImages = [];

        if (!is_array($images)) {

            http_response_code(422);
            echo "Les images sont invalides.";
            return;
        }


        $validImages = [];
        $pendingFiles = [];

        for ($index = 0; $index < 3; $index++) {

            $error = $files['error'][$index] ?? UPLOAD_ERR_NO_FILE;

            if ($error !== UPLOAD_ERR_NO_FILE) {

                $pendingFiles[$index] = [
                    'error' => $error,
                    'size' => $files['size'][$index],
                    'tmp_name' => $files['tmp_name'][$index]
                ];

                continue;
            }

            $image = $images[$index] ?? '';

            if (!is_string($image)) {
                http_response_code(422);
                echo "L'image est invalide.";
                return;
            }

            $image = trim($image);

            if ($image === '') {
                continue;
            }

            $isValidUrl = filter_var($image, FILTER_VALIDATE_URL) &&
                in_array(parse_url($image, PHP_URL_SCHEME), ['http', 'https']);

            $isLocalImage = preg_match(
                '~^/public/images/(?:uploads/)?[\p{L}0-9_-]+\.(jpg|jpeg|png|webp|gif)$~iu',
                $image
            );

            if (mb_strlen($image) > 255 ||
                (!$isValidUrl && !$isLocalImage)) {

                http_response_code(422);
                echo "L'URL de l'image est invalide.";
                return;
            }

            $validImages[$index] = $image;
        }

        $imageCount = count($validImages) + count($pendingFiles);

        if ($imageCount < 1 || $imageCount > 3) {

            http_response_code(422);
            echo "Vous devez ajouter entre une et trois images.";
            return;
        }


        if ($name === '' || $address === '') {

            http_response_code(422);
            echo "Le nom et l'adresse sont obligatoires.";
            return;
        }

        if (mb_strlen($name) > 200 ||
            mb_strlen($address) > 100 ||
            mb_strlen($postalCode) > 15) {

            http_response_code(422);
            echo "Un champ dépasse la longueur autorisée.";
            return;
        }

        $cityModel = new City;

        if (!$cityModel->belongsToProvince($cityId, $provinceId)) {

            http_response_code(422);
            echo "La ville sélectionnée ne correspond pas à la province.";
            return;
        }

        $updatedShop = [
            'name' => $name,
            'description' => $description,
            'address' => $address,
            'postal_code' => $postalCode,
            'city_id' => $cityId,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {

            foreach ($pendingFiles as $index => $file) {

                $imagePath = $this->uploadImage($file);

                $uploadedImages[] = $imagePath;

                $validImages[$index] = $imagePath;
            }

            ksort($validImages);

            $validImages = array_values($validImages);

            $shopModel->beginTransaction();

            if (!$shopModel->update($updatedShop, $id)) {

                throw new \Exception(
                    "Impossible de modifier la crèmerie."
                );
            }

            // Supprimer les anciennes images

            $sql = "DELETE FROM shop_images
                WHERE shop_id = :shop_id";

            $stmt = $shopModel->prepare($sql);

            $stmt->bindValue(':shop_id', $id, \PDO::PARAM_INT);

            if (!$stmt->execute()) {

                throw new \Exception(
                    "Impossible de supprimer les anciennes images."
                );
            }

            // Enregistrer les nouvelles images

            $sql = "INSERT INTO shop_images
                (image_url, position, shop_id)
                VALUES (:image_url, :position, :shop_id)";

            $stmt = $shopModel->prepare($sql);

            foreach ($validImages as $index => $image) {

                $stmt->bindValue(':image_url', $image);

                $stmt->bindValue(
                    ':position', $index + 1, \PDO::PARAM_INT
                );

                $stmt->bindValue(
                    ':shop_id', $id, \PDO::PARAM_INT
                );

                if (!$stmt->execute()) {

                    throw new \Exception(
                        "Impossible d'ajouter l'image."
                    );
                }
            }

            $shopModel->commit();

            header('Location: ' . BASE . '/shops/owned');

            exit;


        } catch (\Exception $e) {

            if ($shopModel->inTransaction()) {
                $shopModel->rollBack();
            }

            foreach ($uploadedImages as $imagePath) {

                $filePath = dirname(__DIR__) . $imagePath;

                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }

            if ($e instanceof \InvalidArgumentException) {

                http_response_code(422);

                echo $e->getMessage();

                return;
            }

            http_response_code(500);

            echo "Impossible de modifier la crèmerie et ses images.";
        }

    }

    public function delete(array $data, array $params)
    {

        Auth::privilege('owner');

        $id = (int)($params['id'] ?? 0);

        $shopModel = new Shop;

        $shop = $shopModel->selectDetail($id);

        if (!$shop) {

            http_response_code(404);

            echo "Crèmerie introuvable.";

            return;
        }

        if ((int)$shop['owner_id'] !== (int)$_SESSION['user_id']) {

            http_response_code(403);

            echo "Vous ne pouvez pas supprimer cette crèmerie.";

            return;
        }

        try {

            $shopModel->beginTransaction();

            // Supprimer les images associées

            $sql = "DELETE FROM shop_images
                WHERE shop_id = :shop_id";

            $stmt = $shopModel->prepare($sql);

            $stmt->bindValue(':shop_id', $id, \PDO::PARAM_INT);

            if (!$stmt->execute()) {

                throw new \Exception(
                    "Impossible de supprimer les images."
                );
            }

            // Supprimer la crèmerie

            if (!$shopModel->delete($id)) {

                throw new \Exception(
                    "Impossible de supprimer la crèmerie."
                );
            }

            $shopModel->commit();

            header('Location: ' . BASE . '/shops/owned');

            exit;

        } catch (\Exception $e) {

            if ($shopModel->inTransaction()) {

                $shopModel->rollBack();
            }

            if ($e instanceof \PDOException &&
                $e->getCode() === '23000') {

                http_response_code(409);

                echo "Cette crèmerie contient des données associées.";

                return;
            }

            http_response_code(500);

            echo "Impossible de supprimer la crèmerie.";
        }
    }
}
