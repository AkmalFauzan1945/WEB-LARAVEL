<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Add Variant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <h3 class="text-lg font-semibold mb-4">
                        Add Product Variant Color
                    </h3>

                    {{-- ERROR HANDLING --}}
                    @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('product-variant.store') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- PRODUCT ID (WAJIB) --}}
                        <input type="hidden" name="product_id" value="{{ $product->id ?? request('product_id') }}">

                        {{-- COLOR --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Color
                            </label>

                            <input type="text" name="color"
                                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600"
                                placeholder="BLACK / WHITE / RED" required>
                        </div>

                        {{-- COLOR CODE --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Color Code
                            </label>

                            <input type="text" name="color_code"
                                class="w-full border rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600"
                                placeholder="#000000">
                        </div>

                        <input type="hidden" name="stock" value="0">

                        {{-- BUTTON --}}
                        <div class="flex gap-3 pt-2">

                            <button type="submit"
                                class="group inline-flex items-center bg-blue-200 hover:bg-blue-700 text-blue-600 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">

                                <div
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 group-hover:text-blue-700 transition-all duration-300">
                                    <i class="fi fi-sr-disk text-sm"></i>
                                </div>
                                <div class="pl-2 pr-6 py-2 text-xs font-medium">
                                    Save
                                </div>

                            </button>

                            <a href="{{ route('products.show', $product->id) }}"
                                class="group inline-flex items-center bg-gray-200 hover:bg-gray-800 text-gray-700 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">

                                <div
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-700 group-hover:bg-gray-700 group-hover:text-white transition-all duration-300">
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