<x-jobs.layout title="Edit Category">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Edit category')"
            :description="__('Update the selected job category.')"
            :breadcrumbs="[['label' => __('Categories'), 'url' => route('categories.index')], ['label' => $category->name]]"
        />

        <x-ui.card class="max-w-2xl" :title="__('Category details')" :description="__('Category name shown to owners when they create a job.')">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-6">
                @method('PUT')
                @include('categories._form', ['category' => $category, 'submitLabel' => __('Save changes')])
            </form>
        </x-ui.card>
    </div>
</x-jobs.layout>
