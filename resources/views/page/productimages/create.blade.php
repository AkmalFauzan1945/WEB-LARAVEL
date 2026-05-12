<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Add Product Image
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-semibold mb-4">
                        Upload Image for:
                        <span class="text-blue-500">{{ $product->name }}</span>
                    </h3>

                    @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('product-images.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-5">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <!-- FILE INPUT -->
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Upload Image
                            </label>

                            <input type="file" name="image" accept="image/*"
                                class="block w-full text-sm border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 p-2">
                        </div>

                        <div class="flex gap-3 pt-2">

                            <button type="submit"
                                class="group inline-flex items-center bg-blue-200 hover:bg-blue-700 text-blue-600 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">
                                <div
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 group-hover:text-blue-700 transition-all duration-300">
                                    <i class="fi fi-sr-upload text-sm"></i>
                                </div>

                                <div class="pl-2 pr-6 py-2 text-xs font-medium">
                                    Upload Image
                                </div>

                            </button>

 
                            <a href="{{ route('products.show', $product->id) }}"
                                class="group inline-flex items-center bg-gray-200 hover:bg-gray-700 text-gray-600 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">
                                <div
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 group-hover:bg-gray-700 group-hover:text-white transition-all duration-300">
                                    <i class="fi fi-sr-arrow-left text-sm"></i>
                                </div>

                                <div class="pl-2 pr-6 py-2 text-xs font-medium">
                                    Back
                                </div>

                            </a>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>