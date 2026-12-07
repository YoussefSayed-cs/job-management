<x-jobs.layout title="Create Category">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Create category')"
            :description="__('Add a new category to the platform.')"
            :breadcrumbs="[['label' => __('Categories'), 'url' => route('categories.index')], ['label' => __('Create')]]"
        />

        <x-ui.card class="max-w-2xl" :title="__('Category details')" :description="__('Choose a clear name that helps owners classify their jobs.')">
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-6">
                @include('categories._form', [
                    'category' => null,
                    'submitLabel' => __('Create category'),
                ])
            </form>
        </x-ui.card>
    </div>
</x-jobs.layout>
