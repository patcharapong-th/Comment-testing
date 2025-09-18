<!DOCTYPE html>
<html lang="en" class="bg-gray-900">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
    <title>Home</title>
</head>

<body>
    <div class="">
        <header class=" absolute inset-x-0 top-0 z-50">
            <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">
                <div class="flex lg:flex-1">

                </div>
                <div class="flex lg:hidden">
                    <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700">
                        <span class="sr-only">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="hidden lg:flex lg:gap-x-12">
                    <a href="/" class="text-white text-2xl">Home</a>
                    <a href="/create_product" class="text-white text-2xl">Create product</a>
                </div>
                <div class="hidden lg:flex lg:flex-1 lg:justify-end">
                    @auth
                    <span class="text-sm/6 font-semibold text-white">
                        {{ Auth::user()->name }}
                    </span>
                    <form action="/logout" method="POST" class="ml-4">
                        @csrf
                        <a href="/login">
                            <button type="submit" class="text-sm/6 font-semibold text-red-400 hover:text-red-300">
                                Logout
                            </button>
                        </a>
                    </form>
                    @else
                    <a href="/login" class="text-sm/6 font-semibold text-white">
                        Log in <span aria-hidden="true">&rarr;</span>
                    </a>
                    @endauth
                </div>
            </nav>
            <el-dialog>
                <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
                    <div tabindex="0" class="fixed inset-0 focus:outline-none">
                        <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10">
                            <div class="flex items-center justify-between">
                                <a href="#" class="-m-1.5 p-1.5">
                                    <span class="sr-only">Your Company</span>
                                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=600" alt="" class="h-8 w-auto" />
                                </a>
                                <button type="button" command="close" commandfor="mobile-menu" class="-m-2.5 rounded-md p-2.5 text-gray-700">
                                    <span class="sr-only">Close menu</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-6 flow-root">
                                <div class="-my-6 divide-y divide-gray-500/10">
                                    <div class="space-y-2 py-6">
                                    </div>
                                    <div class="py-6">
                                        <a href="/login" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-gray-900 hover:bg-gray-50">Log in</a>
                                    </div>
                                </div>
                            </div>
                        </el-dialog-panel>
                    </div>
                </dialog>
            </el-dialog>
        </header>

        <div class="relative isolate px-6 pt-14 lg:px-8">

            <div class="bg-white py-24 sm:py-32 rounded-3xl">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    @foreach($products as $product)
                    <div class="relative mt-8 flex items-center gap-x-4 justify-self-start">
                        <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-full bg-gray-50" />
                        <span class="text-[20px] font-semibold text-black">
                            {{ $product->user->name }}
                        </span>
                    </div>
                    <div class="flex flex-col justify-center mx-auto pl-3 pr-3 mt-5 pb-10">
                        <span class="text-xl">Name: {{ $product->name}} </span>
                        <span class="text-xl break-words">Description: {{ $product->description}} </span>
                        <span class="text-xl">Price: {{ $product->price}} Bath</span>
                    </div>
                    <div class="flex justify-center items-center mx-auto pl-3 pr-3 mt-5 pb-10 border-b border-gray-200">
                    </div>
                    <div class="flex">
                        <div class="flex-col w-[100%] mx-auto mt-10  max-w-2xl gap-x-8 gap-y-16  pt-2 sm:mt-4 sm:pt-4 lg:mx-0 lg:max-w-none">
                            <div class="w-[100%]">
                                @foreach($product->comments as $comment)
                                <div class="bg-gray-200 rounded-xl p-5 mt-5 mb-5">
                                    <div class="relative flex items-center gap-x-4 justify-self-start">
                                        <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-full bg-gray-50" />
                                        <div class="text-sm/6">
                                            <p class="font-semibold text-gray-900">
                                                {{ $comment->user->name }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-x-4 text-xs mt-5">
                                        <time datetime="2020-03-16" class="text-gray-500">{{ $comment->created_at->format('d M Y') }}</time>
                                    </div>
                                    <div class="group relative grow">

                                        <p class="mt-5 line-clamp-3 text-sm/6 text-gray-600">{{ $comment->comment }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>



                        </div>
                    </div>
                    <div class="relative mt-8 flex items-center gap-x-4 justify-self-start">
                        @auth
                        <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-full bg-gray-50" />
                        <span class="text-[20px] font-semibold text-black">
                            {{ Auth::user()->name }}
                        </span>
                        @else
                        <span></span>
                        @endauth
                    </div>
                    <form action="/comments" method="POST">
                        <div class="sm:col-span-2">
                            <label for="comment" class="block text-sm/6 font-semibold text-gray-900">Comment</label>
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="mt-2.5">
                                <textarea id="comment" name="comment" rows="4"
                                    class="block w-full rounded-md bg-white px-3.5 py-2 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 resize-none"
                                    oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                            </div>
                        </div>
                        <div class="mt-5">
                            <button type="submit" class="block w-[120px] rounded-md bg-indigo-600 px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">submit</button>
                        </div>
                    </form>
                    @endforeach()

                </div>
            </div>
        </div>
    </div>
    </div>

</body>

</html>