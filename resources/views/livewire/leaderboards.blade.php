<div>
    <section class="px-8 py-10">
        <x-mary-card title="Leaderboards" subtitle="TorchCraft Leaderboards" separator>
            <div class="p-6 grid xl:grid-cols-3 grid-cols-1 gap-4 px-4">
                <div
                    class="relative flex flex-col bg-clip-border rounded-xl border border-gray-300 overflow-hidden shadow-sm">
                    <a href="{{ route('survival') }}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110">
                        <div class="p-4">
                            <div class="relative text-center">
                                <img
                                    src="https://torchcraft.nl/images/gamemodes-survival.jpg"
                                    class="h-full w-full rounded-xl"
                                    alt="Survival"
                                />
                                <div class="w-full absolute top-0 left-0 text-center mt-20">
                                    <h2 class="text-4xl font-bold text-orange-500/80 text-center">
                                        Survival
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div
                    class="relative flex flex-col bg-clip-border rounded-xl border border-gray-300 overflow-hidden shadow-sm">
                    <a href="{{ route('skyblock') }}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110">
                        <div class="p-4">
                            <div class="relative text-center">
                                <img
                                    src="https://torchcraft.nl/images/gamemodes-skyblock.jpg"
                                    class="h-full w-full rounded-xl"
                                    alt="SkyBlock"
                                />
                                <div class="w-full absolute top-0 left-0 text-center mt-20">
                                    <h2 class="text-4xl font-bold text-orange-500/80 text-center">
                                        SkyBlock
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div
                    class="relative flex flex-col bg-clip-border rounded-xl border border-gray-300 overflow-hidden shadow-sm">
                    <a href="{{ route('creative') }}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110">
                        <div class="p-4">
                            <div class="relative text-center">
                                <img
                                    src="https://torchcraft.nl/images/gamemodes-creative.jpg"
                                    class="h-full w-full rounded-xl"
                                    alt="Creative"
                                />
                                <div class="w-full absolute top-0 left-0 text-center mt-20">
                                    <h2 class="text-4xl font-bold text-orange-500/80 text-center">
                                        Creative
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div
                    class="relative flex flex-col bg-clip-border rounded-xl border border-gray-300 overflow-hidden shadow-sm">
                    <a href="{{ route('hardcore') }}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110">
                        <div class="p-4">
                            <div class="relative text-center">
                                <img
                                    src="https://torchcraft.nl/images/gamemodes-hardcore.jpg"
                                    class="h-full w-full rounded-xl"
                                    alt="Hardcore"
                                />
                                <div class="w-full absolute top-0 left-0 text-center mt-20">
                                    <h2 class="text-4xl font-bold text-orange-500/80 text-center">
                                        Hardcore
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </x-mary-card>
    </section>
</div>
