<x-jobs.layout title="Notifications">
    <div class="space-y-6">
        <x-ui.page-header :title="__('Notifications')" :description="__('Updates about your company and applications.')">
            @if (auth()->user()->unreadNotifications()->exists())
                <x-slot:actions>
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">{{ __('Mark all as read') }}</button>
                    </form>
                </x-slot:actions>
            @endif
        </x-ui.page-header>
        <x-ui.toast />
        @if ($notifications->isEmpty())
            <x-ui.empty-state icon="bell" :title="__('You’re all caught up')" :text="__('New notifications will appear here.')" />
        @else
            <x-ui.card :padding="false">
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($notifications as $notification)
                        <div class="flex items-start gap-3 px-5 py-4 @if (is_null($notification->read_at)) bg-indigo-50/40 dark:bg-indigo-950/10 @endif">
                            <span class="relative mt-0.5 flex size-10 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                @if (\Illuminate\Support\Str::contains($notification->type, 'Application'))<flux:icon.document-text class="size-5" />
                                @elseif (\Illuminate\Support\Str::contains($notification->type, 'Company'))<flux:icon.building-office class="size-5" />
                                @else<flux:icon.bell class="size-5" />@endif
                                @if (is_null($notification->read_at))<span class="absolute -right-0.5 -top-0.5 size-2.5 rounded-full bg-indigo-600 ring-2 ring-white dark:ring-slate-900" aria-label="{{ __('Unread') }}"></span>@endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm @if (is_null($notification->read_at)) font-semibold text-slate-900 dark:text-white @else text-slate-700 dark:text-slate-300 @endif">{{ $notification->data['message'] ?? \Illuminate\Support\Str::headline($notification->type) }}</p>
                                @if (!empty($notification->data['job_title']))<p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $notification->data['job_title'] }}</p>@endif
                                <div class="mt-2 flex flex-wrap items-center gap-3">
                                    <time class="text-xs text-slate-500 dark:text-slate-400" datetime="{{ $notification->created_at->toAtomString() }}">{{ $notification->created_at->diffForHumans() }}</time>
                                    @if (is_null($notification->read_at))<form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400">{{ __('Mark as read') }}</button></form>@endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
            <div>{{ $notifications->links() }}</div>
        @endif
    </div>
</x-jobs.layout>
