<?php

namespace App\Controllers;

use App\Models\Build;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\BuildComponent;
use App\Models\Component;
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

    private function findBuild(int $id): Build
    {
        $build = Build::getOne($id);
        if ($build === null) {
            throw new HttpException(404, 'Zostava nebola nájdená.');
        }
        return $build;
    }
}