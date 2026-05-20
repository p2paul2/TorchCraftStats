<div>
    <x-leaderboard-page name="{{ $this->boardName }}">
        <div class="flex flex-col sm:flex-row sm:justify-between mb-2 sm:gap-0">
            <div class="flex gap-2 mb-2 md:mb-0">
                <div class="w-full overflow-x-scroll rounded-lg lg:overflow-visible">
                    <div class="flex divide-x divide-gray-800 row place-items-start">
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_statistic_deaths') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none first:rounded-l-lg -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_statistic_deaths', 'Deaths')">
                            Deaths
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_advancements_completedAmount') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_advancements_completedAmount', 'Advancements Completed')">
                            Advancements Completed
                        </button>
                        <button
                            type="button"
                            data-state="{{ $this->isTableName('ajlb_statistic_damage_taken') ? 'active' : 'inactive' }}"
                            class="align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none last:rounded-r-lg data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600"
                            wire:click="setTableAndBoard('ajlb_statistic_damage_taken', 'Damage Taken')">
                            Damage Taken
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
        <livewire:aj-leaderboards-table tableName="hardcore_leaderboard" name="{{ $this->boardName }}" connectionName="hardcore_mariadb" dbTableName="{{ $this->tableName }}" :$timeframe lazy />
    </x-leaderboard-page>
</div>
