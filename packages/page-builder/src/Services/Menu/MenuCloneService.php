<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Menu;

use DB;
use Illuminate\Database\Eloquent\Collection;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Model\Menu\MenuTranslation;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Throwable;

final readonly class MenuCloneService
{
    public function __construct(
        private MenuRepository $menuRepository
    ) {
    }

    /**
     * Клонирует один элемент меню в другой тип меню.
     * Создает копию с новым UUID и правильной структурой nested set.
     *
     * @param Menu $sourceMenu Исходный элемент меню для клонирования
     * @param string $targetMenuTypeId ID типа меню, в который клонируем
     * @param string|null $targetParentId ID родителя в целевом типе меню (null = корневой элемент)
     * @return Menu Клонированный элемент меню
     *
     * @throws Throwable
     */
    public function cloneMenuItem(
        Menu $sourceMenu,
        string $targetMenuTypeId,
        ?string $targetParentId = null
    ): Menu {
        return DB::transaction(function () use ($sourceMenu, $targetMenuTypeId, $targetParentId) {
            $sourceMenu->loadMissing('translations');

            $clonedMenu = new Menu();
            $clonedMenu->fill([
                'active' => $sourceMenu->active,
                'sort' => $sourceMenu->sort,
                'url' => $sourceMenu->url,
                'menu_type_id' => $targetMenuTypeId,
                'icon' => $sourceMenu->icon,
                'cnt_columns' => $sourceMenu->cnt_columns,
                'in_column' => $sourceMenu->in_column,
                'is_bold' => $sourceMenu->is_bold,
                'is_link' => $sourceMenu->is_link,
                'target_blank' => $sourceMenu->target_blank,
            ]);

            if ($targetParentId) {
                $parentMenu = $this->menuRepository->findFirstByIdTypeId($targetParentId, $targetMenuTypeId);
                if ($parentMenu) {
                    $clonedMenu->appendToNode($parentMenu);
                } else {
                    $clonedMenu->makeRoot();
                }
            } else {
                $clonedMenu->makeRoot();
            }

            $clonedMenu->save();

            foreach ($sourceMenu->translations as $translation) {
                MenuTranslation::create([
                    'menu_id' => $clonedMenu->id,
                    'locale' => $translation->locale,
                    'title' => $translation->title,
                ]);
            }

            return $clonedMenu->fresh(['translations']);
        }, 2);
    }

    /**
     * Клонирует дерево меню (элемент со всеми дочерними элементами) в другой тип меню.
     * Рекурсивно копирует всю иерархию с сохранением структуры.
     *
     * @param Menu $sourceRootMenu Корневой элемент меню для клонирования
     * @param string $targetMenuTypeId ID типа меню, в который клонируем
     * @param string|null $targetParentId ID родителя в целевом типе меню (null = корневой элемент)
     * @return Menu Клонированный корневой элемент меню
     *
     * @throws Throwable
     */
    public function cloneMenuTree(
        Menu $sourceRootMenu,
        string $targetMenuTypeId,
        ?string $targetParentId = null
    ): Menu {
        return DB::transaction(function () use ($sourceRootMenu, $targetMenuTypeId, $targetParentId) {
            $sourceTree = $this->getMenuTree($sourceRootMenu);

            $clonedRoot = $this->cloneMenuItem($sourceRootMenu, $targetMenuTypeId, $targetParentId);

            $this->cloneChildrenRecursive($sourceTree, $clonedRoot, $targetMenuTypeId, $sourceRootMenu->id);

            return $clonedRoot->fresh(['children']);
        }, 2);
    }

    /**
     * Получает дерево меню с дочерними элементами.
     *
     * @param Menu $menu Корневой элемент
     * @return Collection<int, Menu> Коллекция элементов дерева
     */
    private function getMenuTree(Menu $menu): Collection
    {
        return Menu::query()
            ->where('menu_type_id', $menu->menu_type_id)
            ->where('_lft', '>=', $menu->_lft)
            ->where('_rgt', '<=', $menu->_rgt)
            ->orderBy('_lft')
            ->with('translations')
            ->get();
    }

    /**
     * Рекурсивно клонирует дочерние элементы меню.
     *
     * @param Collection<int, Menu> $sourceTree Исходное дерево
     * @param Menu $parentMenu Родительский элемент в целевом типе меню
     * @param string $targetMenuTypeId ID целевого типа меню
     * @param string|null $sourceParentId ID исходного родителя для поиска дочерних элементов
     *
     * @throws Throwable
     */
    private function cloneChildrenRecursive(
        Collection $sourceTree,
        Menu $parentMenu,
        string $targetMenuTypeId,
        ?string $sourceParentId = null
    ): void {
        $children = $sourceTree->filter(static fn (Menu $item) => $item->parent_id === $sourceParentId);

        foreach ($children as $child) {
            $clonedChild = $this->cloneMenuItem($child, $targetMenuTypeId, $parentMenu->id);

            $this->cloneChildrenRecursive($sourceTree, $clonedChild, $targetMenuTypeId, $child->id);
        }
    }

    /**
     * Клонирует все меню из одного типа в другой тип.
     * Создает полную копию всех корневых элементов и их деревьев.
     *
     * @param string $sourceMenuTypeId ID исходного типа меню
     * @param string $targetMenuTypeId ID целевого типа меню
     * @return Collection<int, Menu> Коллекция клонированных корневых элементов
     *
     * @throws Throwable
     */
    public function cloneAllMenusFromType(
        string $sourceMenuTypeId,
        string $targetMenuTypeId
    ): Collection {
        return DB::transaction(function () use ($sourceMenuTypeId, $targetMenuTypeId) {
            $rootMenus = Menu::query()
                ->where('menu_type_id', $sourceMenuTypeId)
                ->whereNull('parent_id')
                ->with('translations')
                ->orderBy('sort')
                ->get();

            $clonedRoots = collect();

            foreach ($rootMenus as $rootMenu) {
                $clonedRoot = $this->cloneMenuTree($rootMenu, $targetMenuTypeId);
                $clonedRoots->push($clonedRoot);
            }

            return $clonedRoots;
        }, 2);
    }
}
