<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\Favorite;
use App\Models\City;
use App\Models\Province;
use App\Providers\View;
use App\Providers\Auth;

class ShopController
{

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
            'isFavorite' => $isFavorite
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

        if (!is_array($images)) {
            http_response_code(422);
            echo "Les images sont invalides.";
            return;
        }

        $validImages = [];

        foreach ($images as $image) {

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
                '~^/public/images/[\p{L}0-9_-]+\.(jpg|jpeg|png|webp|gif)$~iu',
                $image
            );

            if (mb_strlen($image) > 255 ||
                (!$isValidUrl && !$isLocalImage)) {

                http_response_code(422);
                echo "L'URL de l'image est invalide.";
                return;
            }

            $validImages[] = $image;
        }

        if (count($validImages) < 1 || count($validImages) > 3) {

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

        if (!is_array($images)) {

            http_response_code(422);
            echo "Les images sont invalides.";
            return;
        }

        $validImages = [];

        foreach ($images as $image) {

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
                '~^/public/images/[\p{L}0-9_-]+\.(jpg|jpeg|png|webp|gif)$~iu',
                $image
            );

            if (mb_strlen($image) > 255 ||
                (!$isValidUrl && !$isLocalImage)) {

                http_response_code(422);
                echo "L'URL de l'image est invalide.";
                return;
            }

            $validImages[] = $image;
        }

        if (count($validImages) < 1 || count($validImages) > 3) {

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
