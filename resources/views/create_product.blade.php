<!DOCTYPE html>
<html lang="en" class="bg-gray-900">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <title>Create Product</title>
</head>

<body>
    <div>
        <header class="absolute inset-x-0 top-0 z-50">
            <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">
                <div class="flex lg:flex-1"></div>
                <div class="hidden lg:flex lg:gap-x-12">
                    <a href="/" class="text-white text-2xl">Home</a>
                    <a href="/create_product" class="text-white text-2xl">Create Product</a>
                </div>
                <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                    @auth
                    <span class="text-sm/6 font-semibold text-white">{{ Auth::user()->name }}</span>
                    <form action="/logout" method="POST" class="ml-4">
                        @csrf
                        <button type="submit" class="text-sm/6 font-semibold text-red-400 hover:text-red-300">Logout</button>
                    </form>
                    @else
                    <a href="/login" class="text-sm/6 font-semibold text-white">
                        Log in <span aria-hidden="true">&rarr;</span>
                    </a>
                    @endauth
                </div>
            </nav>
        </header>

        <div class="relative isolate px-6 pt-24 lg:px-8">
            <div class="bg-white py-24 sm:py-32 rounded-3xl max-w-3xl mx-auto px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Create New Product</h2>

                <form action="/create_product" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-900">Product Name</label>
                        <input type="text" name="name" id="name" required
                            class="mt-2 block w-full rounded-md bg-white px-3 py-2 text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-900">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="mt-2 block w-full rounded-md bg-white px-3 py-2 text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 resize-none"
                            oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-900">Price</label>
                        <input type="number" name="price" id="price" step="0.01" required
                            class="mt-2 block w-full rounded-md bg-white px-3 py-2 text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">
                    </div>

                    <div class="mt-5">
                        <button type="submit"
                            class="block w-[120px] rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Create
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>