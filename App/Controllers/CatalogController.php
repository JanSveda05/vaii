<?php
namespace App\Controllers;


use App\Models\Component;
use App\Models\Category;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Configuration;
use App\Models\User;

class CatalogController extends BaseController
{
    public function index(Request $request): Response
    {
        $components = Component::getAll(orderBy: 'id DESC');
        $identity = $this->user->isLoggedIn() ? $this->user->getIdentity() : null;
        $isAdmin = $identity instanceof User && $identity->getRole() === 'admin';

        return $this->html([
            'components' => $components,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'index') {
            return true;
        }

        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $identity = $this->user->getIdentity();
        return $identity instanceof User && $identity->getRole() === 'admin';
    }

    public function add(Request $request): Response
    {
        return $this->html([
            'component' => new Component(),
            'categories' => Category::getAll(orderBy: '`name` ASC'),
            'errors' => []
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        $component = $this->findComponent((int)$request->value('id'));
        return $this->html([
            'component' => $component,
            'categories' => Category::getAll(orderBy: '`name` ASC'),
            'errors' => []
        ], 'form');
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $component = $id > 0 ? $this->findComponent($id) : new Component();

        $component->setFromRequest($request);

        $categoryId = $request->post('categoryId');
        $component->setCategoryId($categoryId !== '' && $categoryId != null ? (int)$categoryId : null);

        $errors = [];
        if (empty($component->getName())) {
            $errors[] = 'Názov komponentu nesmie byť prázdny.';
        }
        if (trim((string)$component->getManufacturer()) === '') {
            $errors[] = 'Výrobca nesmie byť prázdny.';
        }
        if ($component->getPrice() === null || (float)$component->getPrice() < 0) {
            $errors[] = 'Cena musí byť nezáporné číslo.';
        }
        if ($component->getPowerW() !== null && (int)$component->getPowerW() < 0) {
            $errors[] = 'Spotreba musí byť nezáporné číslo.';
        }
        if ($categoryId !== null && Category::getOne((int)$categoryId) === null) {
            $errors[] = 'Vybraná kategória neexistuje.';
        }

        $file = $request->file('image');
        $hasNewFile = ($file !== null && $file->getName() !== '');
        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $newFileName = null;

        if ($hasNewFile) {
            if (!$file->isOk()) {
                $errors[] = 'Súbor sa nepodarilo nahrať: ' . $file->getErrorMessage();
            } elseif ($file->getSize() > Configuration::MAX_UPLOAD_SIZE) {
                $maxMb = (int)(Configuration::MAX_UPLOAD_SIZE / (1024 * 1024));
                $errors[] = "Obrázok nesmie byť väčší ako {$maxMb} MB.";
            } else {
                $realMime = mime_content_type($file->getFileTempPath());
                if ($realMime === false || !isset($allowedMime[$realMime])) {
                    $formats = implode(', ', array_map('strtoupper', array_unique($allowedMime)));
                    $errors[] = "Povolené formáty obrázka sú len: {$formats}.";
                } else {
                    $newFileName = bin2hex(random_bytes(8)) . '.' . $allowedMime[$realMime];
                }
            }
        }

        if (count($errors) > 0) {
            return $this->html([
                'component' => $component,
                'categories' => Category::getAll(orderBy: '`name` ASC'),
                'errors' => $errors
            ], 'form');
        }

        if ($hasNewFile && $newFileName !== null) {
            if (!is_dir(Configuration::UPLOAD_DIR)) {
                mkdir(Configuration::UPLOAD_DIR, 0755, true);
            }
            if (!$file->store(Configuration::UPLOAD_DIR . $newFileName)) {
                throw new HttpException(500, 'Nepodarilo sa uložiť súbor.');
            }
            $oldFileName = $component->getImage();
            $component->setImage($newFileName);
            if ($oldFileName !== null && is_file(Configuration::UPLOAD_DIR . $oldFileName)) {
                unlink(Configuration::UPLOAD_DIR . $oldFileName);
            }
        }

        $component->save();
        return $this->redirect($this->url('catalog.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $component = $this->findComponent((int)$request->post('id'));
        $imageName = $component->getImage();
        $component->delete();

        if ($imageName !== null && is_file(Configuration::UPLOAD_DIR . $imageName)) {
            unlink(Configuration::UPLOAD_DIR . $imageName);
        }
        return $this->redirect($this->url('catalog.index'));
    }

    private function findComponent(int $id): Component
    {
        $component = Component::getOne($id);
        if ($component === null) {
            throw new HttpException(404, 'Komponent nebol nájdený.');
        }
        return $component;
    }
}