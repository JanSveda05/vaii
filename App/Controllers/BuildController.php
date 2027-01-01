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
        foreach ($existing as $bc) {
            $component = $bc->getOneRelated(Component::class);
            if ($component !== null && $component->getCategoryId() !== null) {
                $selected[$component->getCategoryId()] = $component->getId();
            }
        }

        return $this->renderConfigurator($build, $selected, []);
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