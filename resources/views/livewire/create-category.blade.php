<div>
    <h1 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white sm:text-3xl">category component</h1>


    <div x-data="{ open: false }">
        <button @click="open = true">Expand</button>

        <span x-show="open">
            Content...
        </span>
    </div>
</div>
