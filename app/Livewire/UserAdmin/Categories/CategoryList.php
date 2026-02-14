<?php

namespace App\Livewire\UserAdmin\Categories;

use App\Models\Category;
use App\Services\serv\categoryManager;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryList extends Component
{

    use WithPagination;

    public $search = '';
    public $categoryIdToDelete = null;
    public $categoryNameToDelete = '';

    public bool $initialLoaded = false;
    public function rendered()
    {
        if (!$this->initialLoaded) {
            $this->initialLoaded = true;

            $this->js(<<<'JS'
            setTimeout(() => {
                window.dispatchEvent(new CustomEvent('toast-notification', {
                    detail: [{
                        title: 'موفق',
                        message: 'لیست دسته بندی ها با موفقیت بارگذاری شد.',
                        type: 'success',
                        duration: 5000
                    }]
                }));
            }, 50);
        JS
            );
        }
    }

    public function openDeleteModal($categoryId , $categoryName)
    {
        $this->categoryIdToDelete = $categoryId;
        $this->categoryNameToDelete = $categoryName;
        $this->dispatch('show-delete-modal');
    }

    public function delete()
    {
        $categoryManager = new categoryManager();
        $category = $categoryManager->deleteCategory($this->categoryIdToDelete);
        if ($category) {
            $this->dispatch('toast-notification', [
                'type' => 'success',
                'title' => 'موفق',
                'message' => 'دسته بندی حذف شد.',
                'duration' => 5000
            ]);
        }
        $this->dispatch('close-delete-modal');
        $this->resetPage();
        $this->categoryIdToDelete = null;
        $this->categoryNameToDelete = '';
    }


    #[Layout('panel-admin.master')]
    public function render():View
    {
        $categoryManager = new CategoryManager;
        $categories = $categoryManager->getCategories($this->search);
//        $categories = Category::query()
//            ->when($this->search, function ($query) {
//                $query->where('name', 'like', '%' . $this->search . '%')
//                    ->orWhere('e_name', 'like', '%' . $this->search . '%');
//            })->paginate(10);
        return view('livewire.user-admin.categories.category-list', [
            'categories' => $categories,
        ]);
    }
}
