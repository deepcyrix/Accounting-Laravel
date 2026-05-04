<div class="mb-3" x-data="asOfDatePicker()" x-init="init()" wire:ignore.self
    @aod-cleared.window="selectedDate = ''; currentDate = new Date();">
    <div class="form-floating">
        <input
            type="text"
            name="{{ $name }}"
            class="form-control"
            id="{{ $name }}"
            :value="displayValue"
            :placeholder="selectedDate ? ' ' : ''"
            readonly
            @click="togglePicker"
            style="background-color: transparent; cursor: pointer;">
        <label for="{{ $name }}">{{ $label_name }}</label>
        <button type="button"
                class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-3"
                style="z-index: 10; color: black;"
                x-show="selectedDate"
                @click="selectedDate = ''; currentDate = new Date(); $wire.clearValue()"
                title="Clear date">
            <i class="ti ti-x"></i>
        </button>
    </div>

    <div class="aod-calendar-container p-3 border rounded"
        x-show="showPicker"
        x-cloak
        x-transition
        @click.away="showPicker = false"
        wire:ignore>

        <div class="d-flex flex-column gap-3">
            <div class="d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-sm" @click="previousMonth">
                    <i class="ti ti-chevron-left"></i>
                </button>
                <span class="fw-bold" x-text="currentMonthName + ' ' + currentYear"></span>
                <button type="button" class="btn btn-sm" @click="nextMonth">
                    <i class="ti ti-chevron-right"></i>
                </button>
            </div>

            <div class="aod-calendar-grid">
                <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day">
                    <div class="aod-calendar-weekday text-muted small text-center py-1">
                        <span x-text="day"></span>
                    </div>
                </template>

                <template x-for="day in calendarDays" :key="day.date">
                    <div class="aod-calendar-day"
                        :class="{
                            'text-muted': !day.isCurrentMonth,
                            'selected': selectedDate === day.date,
                            'today': isToday(day.date)
                        }"
                        @click="selectDate(day.date)">
                        <span x-text="day.day"></span>
                    </div>
                </template>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        @click="resetToToday">
                    <i class="ti ti-refresh me-1"></i>Today
                </button>
            </div>
        </div>
    </div>

    <script>
        function asOfDatePicker() {
            return {
                showPicker: false,
                selectedDate: '{{ $value }}',
                currentDate: new Date(),
                monthNames: ['January','February','March','April','May','June','July','August','September','October','November','December'],
                shortMonthNames: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],

                init() {
                    const raw = '{{ $value }}';
                    if (raw) {
                        this.selectedDate = raw;
                        const parts = raw.split('-');
                        if (parts.length === 3) {
                            this.currentDate = new Date(parts[0], parseInt(parts[1]) - 1, 1);
                        }
                    }
                },

                get displayValue() {
                    if (!this.selectedDate) return '';
                    const parts = this.selectedDate.split('-');
                    if (parts.length !== 3) return this.selectedDate;
                    const year  = parseInt(parts[0]);
                    const month = parseInt(parts[1]) - 1;
                    const day   = parseInt(parts[2]);
                    return `${this.shortMonthNames[month]} ${day}, ${year}`;
                },

                togglePicker() {
                    this.showPicker = !this.showPicker;
                },

                get currentYear() {
                    return this.currentDate.getFullYear();
                },

                get currentMonth() {
                    return this.currentDate.getMonth();
                },

                get currentMonthName() {
                    return this.monthNames[this.currentMonth];
                },

                previousMonth() {
                    this.currentDate = new Date(this.currentYear, this.currentMonth - 1, 1);
                },

                nextMonth() {
                    this.currentDate = new Date(this.currentYear, this.currentMonth + 1, 1);
                },

                get calendarDays() {
                    const year  = this.currentYear;
                    const month = this.currentMonth;

                    const firstDay = new Date(year, month, 1);
                    const lastDay  = new Date(year, month + 1, 0);

                    const startDate = new Date(firstDay);
                    startDate.setDate(firstDay.getDate() - firstDay.getDay());

                    const endDate = new Date(lastDay);
                    endDate.setDate(lastDay.getDate() + (6 - lastDay.getDay()));

                    const days = [];
                    const cur  = new Date(startDate);

                    while (cur <= endDate) {
                        days.push({
                            date: this.formatDate(cur),
                            day: cur.getDate(),
                            isCurrentMonth: cur.getMonth() === month,
                        });
                        cur.setDate(cur.getDate() + 1);
                    }

                    return days;
                },

                selectDate(date) {
                    this.selectedDate = date;
                    this.showPicker   = false;
                    @this.call('setValue', date);
                },

                isToday(date) {
                    return date === this.formatDate(new Date());
                },

                resetToToday() {
                    const today = new Date();
                    this.selectDate(this.formatDate(today));
                },

                formatDate(date) {
                    const y = date.getFullYear();
                    const m = (date.getMonth() + 1).toString().padStart(2, '0');
                    const d = date.getDate().toString().padStart(2, '0');
                    return `${y}-${m}-${d}`;
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        .aod-calendar-container {
            position: absolute;
            z-index: 1000;
            background: white;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            border-radius: 8px;
            margin-top: 5px;

            width: 100%;
            max-width: 340px;
            left: 0;
        }

        .aod-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
        }

        .aod-calendar-weekday {
            font-weight: 600;
            padding: 4px;
            font-size: 0.75rem;
        }

        .aod-calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            padding: 4px;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .aod-calendar-day:hover {
            background-color: rgba(32, 107, 196, 0.1);
        }

        .aod-calendar-day.selected {
            background-color: #206bc4;
            color: white;
            font-weight: 600;
        }

        .aod-calendar-day.today {
            border: 1px solid #206bc4;
            font-weight: 600;
        }

        .aod-calendar-day.text-muted {
            color: #adb5bd !important;
        }
    </style>
</div>
