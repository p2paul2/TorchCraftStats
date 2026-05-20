<div>
    <x-leaderboard-page name="{{ $this->boardName }}">
        <div class="flex flex-col sm:flex-row sm:justify-between mb-2 sm:gap-0">
            <div class="flex gap-2 mb-2 md:mb-0">
                <div class="w-full overflow-x-scroll rounded-lg lg:overflow-visible">
                    <div class="flex divide-x divide-gray-800 row place-items-start">
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_vault_eco_balance') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none first:rounded-l-lg -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_vault_eco_balance', 'Balance')">
                            Balance
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_level_bskyblock_island_level') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_level_bskyblock_island_level', 'Island Level')">
                            Island Level
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_ultimatemobcoins_balance') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_ultimatemobcoins_balance', 'Mob Coins')">
                            Mob Coins
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_statistic_mob_kills') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_statistic_mob_kills', 'Mob Kills')">
                            Mob Kills
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_statistic_player_kills') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_statistic_player_kills', 'Player Kills')">
                            Player Kills
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_mcmmo_power_level') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_mcmmo_power_level', 'Power Level')">
                            Power Level
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_player_level') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none last:rounded-r-lg data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_player_level', 'XP Level')">
                            XP Level
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex gap-2">
                <x-buttons.pill-button>
                    <x-slot:start data-state="{{ $this->isTimeframe('weekly') ? 'active' : 'inactive' }}" wire:click="setTimeframe('weekly')">
                        Weekly
                    </x-slot:start>
                    <x-slot:middle data-state="{{ $this->isTimeframe('monthly') ? 'active' : 'inactive' }}" wire:click="setTimeframe('monthly')">
                        Monthly
                    </x-slot:middle>
                    <x-slot:end data-state="{{ $this->isTimeframe('alltime') ? 'active' : 'inactive' }}" wire:click="setTimeframe('alltime')">
                        Alltime
                    </x-slot:end>
                </x-buttons.pill-button>
            </div>
        </div>
        <livewire:aj-leaderboards-table tableName="skyblock_leaderboard" name="{{ $this->boardName }}" connectionName="skyblock_mariadb" dbTableName="{{ $this->tableName }}" :$timeframe />
    </x-leaderboard-page>
</div>
