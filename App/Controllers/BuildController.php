<?php

namespace App\Controllers;

use App\Models\Build;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\BuildComponent;
use App\Models\Component;
use App\Models\Category;
use App\Models\User;
use Framework\Http\HttpException;

class BuildController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (in_array($action, ['index', 'detail'], true)) {
            return true;
        }

        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        $builds = Build::getAll(orderBy: '`createdAt` DESC');

        return $this->html([
            'builds' => $builds,
        ]);
    }

    public function detail(Request $request): Response
    {
        $build = $this->findBuild((int)$request->value('id'));
        $buildComponents = BuildComponent::getAll('`buildId` = ?', [$build->getId()]);

        $items = [];
        foreach ($buildComponents as $bc) {
            $component = $bc->getOneRelated(Component::class);
            if ($component !== null) {
                $items[] = [
                    'component' => $component,
                    'quantity' => $bc->getQuantity(),
                ];
            }
        }

        return $this->html([
            'build' => $build,
            'items' => $items,
        ]);
    }

    public function my(Request $request): Response
    {
        $userId = $this->user->getId();
        $builds = Build::getAll('`userId` = ?', [$userId], orderBy: '`createdAt` DESC');

        return $this->html([
            'builds' => $builds,
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->renderConfigurator(new Build(), [], []);
    }

    public function edit(Request $request): Response
    {
        $build = $this->findBuild((int)$request->value('id'));
        $this->checkOwnership($build);

        $existing = BuildComponent::getAll('`buildId` = ?', [$build->getId()]);
        $selected = [];
        foreach ($existing as $comp) {
            $component = $comp->getOneRelated(Component::class);
            if ($component !== null && $component->getCategoryId() !== null) {
                $selected[$component->getCategoryId()] = $component->getId();
            }
        }

        return $this->renderConfigurator($build, $selected, []);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        if ($id > 0) {
            $build = $this->findBuild($id);
            $this->checkOwnership($build);
        } else {
            $build = new Build();
            $build->setUserId($this->user->getId());
            $build->setCreatedAt(date('Y-m-d H:i:s'));
        }

        $name = trim((string)$request->post('name'));
        $build->setName($name);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Názov zostavy nesmie byť prázdny.';
        } elseif (mb_strlen($name) > 150) {
            $errors[] = 'Názov zostavy môže mať najviac 150 znakov.';
        }

        $rawComponents = $request->post('components');
        $selected = [];
        $validComponents = [];
        $totalPrice = 0.0;

        if (is_array($rawComponents)) {
            foreach ($rawComponents as $categoryId => $componentId) {
                $compId = (int)$componentId;
                if ($compId <= 0) {
                    continue;
                }
                $component = Component::getOne($compId);
                if ($component === null) {
                    $errors[] = 'Vybraný komponent neexistuje.';
                    continue;
                }
                $selected[(int)$categoryId] = $compId;
                $validComponents[$compId] = $component;
                $totalPrice += (float)$component->getPrice();
            }
        }

        if (count($validComponents) === 0) {
            $errors[] = 'Vyber do zostavy aspoň jeden komponent.';
        }

        if (count($errors) > 0) {
            return $this->renderConfigurator($build, $selected, $errors);
        }

        $build->setPriceTotal(number_format($totalPrice, 2, '.', ''));
        $build->save();

        $oldItems = BuildComponent::getAll('`buildId` = ?', [$build->getId()]);
        foreach ($oldItems as $oldItem) {
            $oldItem->delete();
        }

        foreach ($validComponents as $component) {
            $bc = new BuildComponent();
            $bc->setBuildId($build->getId());
            $bc->setComponentId($component->getId());
            $bc->setQuantity(1);
            $bc->save();
        }

        return $this->redirect($this->url('build.detail', ['id' => $build->getId()]));
    }

    private function renderConfigurator(Build $build, array $selected, array $errors): Response
    {
        $categories = Category::getAll(orderBy: '`name` ASC');
        $allComponents = Component::getAll(orderBy: '`name` ASC');

        $componentsByCategory = [];
        foreach ($allComponents as $component) {
            $catId = $component->getCategoryId();
            if ($catId !== null) {
                $componentsByCategory[$catId][] = $component;
            }
        }

        return $this->html([
            'build' => $build,
            'categories' => $categories,
            'componentsByCategory' => $componentsByCategory,
            'selected' => $selected,
            'errors' => $errors,
        ], 'configurator');
    }

    private function checkOwnership(Build $build): void
    {
        $identity = $this->user->getIdentity();
        $isAdmin = $identity instanceof User && $identity->getRole() === 'admin';

        if ($build->getUserId() !== $this->user->getId() && !$isAdmin) {
            throw new HttpException(403, 'Nemáš oprávnenie upravovať túto zostavu.');
        }
    }

    private function findBuild(int $id): Build
    {
        $build = Build::getOne($id);
        if ($build === null) {
            throw new HttpException(404, 'Zostava nebola nájdená.');
        }
        return $build;
    }
}