<x-layouts.app title="Featured">
    <h1 class="text-2xl font-bold">Featured</h1>
    <div class="mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <p class="text-black dark:text-white mt-1">Manage and organize your featured</p>
            </div>
        </div>
    </div>
    @livewire('featured-component')
</x-layouts.app>