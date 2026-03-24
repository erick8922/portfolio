<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <h1 class="text-xl font-bold">Ralph.dev</h1>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">

                    <!-- HERO -->
                    <h1 class="text-4xl font-bold mb-3">Hi, I'm Ralph 👋</h1>
                    <p class="text-gray-500 mb-6">Laravel & Web Developer</p>

                    <a href="/projects" class="bg-blue-500 text-white px-5 py-2 rounded">
                        View My Projects
                    </a>

                    <!-- ABOUT -->
                    <section id="about" class="p-10 text-center">
                        <h2 class="text-3xl font-bold mb-5">About Me</h2>
                        <p class="text-gray-400 max-w-xl mx-auto">
                            I am an IT student passionate about building web applications using Laravel and modern technologies.
                        </p>
                    </section>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
