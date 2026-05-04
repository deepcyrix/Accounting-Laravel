<div class="mb-3" x-data="dateRangePicker()" x-init="init()" wire:ignore.self>
    <div class="form-floating">
        <input type="text" name="{{ $name }}" class="form-control" value="{{ $value }}" id="{{ $name }}" placeholder="Select date range" readonly @click="togglePicker" style="background-color: transparent;">
        <label for="{{ $name }}">{{ $label_name }}</label>
        @if($value)
        <button type="button" class="btn btn-sm btn-link position-absolute end-0 top-50 translate-middle-y me-3" style="z-index: 10; color: black;" wire:click="clear" title="Clear filter">
            <i class="ti ti-x"></i>
        </button>
        @endif
    </div>

    <div class="daterangepicker-container p-3 border rounded"
        style="background: #fff; display: none;"
        x-show="showPicker"
        x-cloak
        x-transition
        @click.away="showPicker = false"
        wire:ignore>
        <div class="d-flex flex-row align-items-start gap-4">
            <div class="period-ranges" style="width: 200px; flex-shrink: 0;">
                <div class="d-flex flex-column gap-1">
                    <h6 class="text-muted mb-2">Quick Select</h6>
                    <button type="button" class="period-btn" @click="setPeriod('today')">
                        Today
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('yesterday')">
                        Yesterday
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('this_week')">
                        This Week
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('last_week')">
                        Last Week
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('this_month')">
                        This Month
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('last_month')">
                        Last Month
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('this_quarter')">
                        This Quarter
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('last_quarter')">
                        Last Quarter
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('this_year')">
                        This Year
                    </button>
                    <button type="button" class="period-btn" @click="setPeriod('last_year')">
                        Last Year
                    </button>
                </div>
            </div>

            <div class="vr" style="height: auto; align-self: stretch; border:1px solid grey;"></div>

            <div style="flex: 1;">
                <div class="d-flex flex-column gap-3">
                    <h6 class="text-muted mb-0">Select Date Range</h6>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-sm" @click="previousMonth">
                            <i class="ti ti-chevron-left"></i>
                        </button>
                        <span class="fw-bold" x-text="currentMonthName + ' ' + currentYear"></span>
                        <button type="button" class="btn btn-sm" @click="nextMonth">
                            <i class="ti ti-chevron-right"></i>
                        </button>
                    </div>

                    <div class="calendar-grid">
                        <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day">
                            <div class="calendar-weekday text-muted small text-center py-1">
                                <span x-text="day"></span>
                            </div>
                        </template>

                        <template x-for="day in calendarDays" :key="day.date">
                            <div class="calendar-day"
                                  :class="{
                                      'text-muted': !day.isCurrentMonth,
                                      'selected': isSelected(day.date),
                                      'in-range': isInRange(day.date),
                                      'start-date': isStartDate(day.date),
                                      'end-date': isEndDate(day.date),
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
                            <i class="ti ti-refresh me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function dateRangePicker() {
            return {
                showPicker: false,
                startDate: '{{ $start_date ?? now()->format('Y-m-d') }}',
                endDate: '{{ $end_date ?? now()->format('Y-m-d') }}',
                minDate: '1900-01-01',
                maxDate: '{{ now()->addYears(10)->format('Y-m-d') }}',
                currentDate: new Date(),
                selecting: false,

                init() {
                    this.startDate = '{{ $start_date ?? now()->format('Y-m-d') }}';
                    this.endDate = '{{ $end_date ?? now()->format('Y-m-d') }}';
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
                    return this.currentDate.toLocaleString('default', { month: 'long' });
                },

                previousMonth() {
                    this.currentDate = new Date(this.currentYear, this.currentMonth - 1, 1);
                },

                nextMonth() {
                    this.currentDate = new Date(this.currentYear, this.currentMonth + 1, 1);
                },

                get calendarDays() {
                    const year = this.currentYear;
                    const month = this.currentMonth;

                    const firstDay = new Date(year, month, 1);
                    const lastDay = new Date(year, month + 1, 0);

                    const startDate = new Date(firstDay);
                    startDate.setDate(firstDay.getDate() - firstDay.getDay());

                    const endDate = new Date(lastDay);
                    endDate.setDate(lastDay.getDate() + (6 - lastDay.getDay()));

                    const days = [];
                    const currentDate = new Date(startDate);

                    while (currentDate <= endDate) {
                        const dateString = this.formatDate(currentDate);
                        days.push({
                            date: dateString,
                            day: currentDate.getDate(),
                            isCurrentMonth: currentDate.getMonth() === month,
                            isToday: dateString === this.formatDate(new Date())
                        });
                        currentDate.setDate(currentDate.getDate() + 1);
                    }

                    return days;
                },

                selectDate(date) {
                    if (!this.startDate || (this.startDate && this.endDate)) {
                        this.startDate = date;
                        this.endDate = null;
                        this.selecting = true;
                    } else if (this.startDate && !this.endDate) {
                        if (new Date(date) < new Date(this.startDate)) {
                            this.endDate = this.startDate;
                            this.startDate = date;
                        } else {
                            this.endDate = date;
                        }
                        this.selecting = false;

                        @this.call('updateDateRange', this.startDate, this.endDate);
                        this.updateInputField();
                    }
                },

                isSelected(date) {
                    return date === this.startDate || date === this.endDate;
                },

                isStartDate(date) {
                    return date === this.startDate;
                },

                isEndDate(date) {
                    return date === this.endDate;
                },

                isInRange(date) {
                    if (!this.startDate || !this.endDate) return false;

                    const current = new Date(date);
                    const start = new Date(this.startDate);
                    const end = new Date(this.endDate);

                    return current > start && current < end;
                },

                isToday(date) {
                    return date === this.formatDate(new Date());
                },

                get formattedRange() {
                    if (this.startDate && this.endDate) {
                        const start = new Date(this.startDate);
                        const end = new Date(this.endDate);
                        return `${(start.getMonth()+1).toString().padStart(2,'0')}/${start.getDate().toString().padStart(2,'0')}/${start.getFullYear()} - ${(end.getMonth()+1).toString().padStart(2,'0')}/${end.getDate().toString().padStart(2,'0')}/${end.getFullYear()}`;
                    }
                    return '';
                },

                setPeriod(period) {
                    const today = new Date();

                    switch(period) {
                        case 'today':
                            this.startDate = this.formatDate(today);
                            this.endDate = this.formatDate(today);
                            break;
                        case 'yesterday':
                            const yesterday = new Date(today);
                            yesterday.setDate(yesterday.getDate() - 1);
                            this.startDate = this.formatDate(yesterday);
                            this.endDate = this.formatDate(yesterday);
                            break;
                        case 'this_week':
                            const weekStart = new Date(today);
                            weekStart.setDate(today.getDate() - today.getDay());
                            const weekEnd = new Date(weekStart);
                            weekEnd.setDate(weekStart.getDate() + 6);
                            this.startDate = this.formatDate(weekStart);
                            this.endDate = this.formatDate(weekEnd);
                            break;
                        case 'last_week':
                            const lastWeek = new Date(today);
                            lastWeek.setDate(today.getDate() - 7);
                            const lastWeekStart = new Date(lastWeek);
                            lastWeekStart.setDate(lastWeek.getDate() - lastWeek.getDay());
                            const lastWeekEnd = new Date(lastWeekStart);
                            lastWeekEnd.setDate(lastWeekStart.getDate() + 6);
                            this.startDate = this.formatDate(lastWeekStart);
                            this.endDate = this.formatDate(lastWeekEnd);
                            break;
                        case 'this_month':
                            const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
                            const monthEnd = new Date(today.getFullYear(), today.getMonth() + 1, 0);
                            this.startDate = this.formatDate(monthStart);
                            this.endDate = this.formatDate(monthEnd);
                            break;
                        case 'last_month':
                            const lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                            const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                            this.startDate = this.formatDate(lastMonthStart);
                            this.endDate = this.formatDate(lastMonthEnd);
                            break;
                        case 'this_quarter':
                            const quarter = Math.floor(today.getMonth() / 3);
                            const quarterStart = new Date(today.getFullYear(), quarter * 3, 1);
                            const quarterEnd = new Date(today.getFullYear(), (quarter + 1) * 3, 0);
                            this.startDate = this.formatDate(quarterStart);
                            this.endDate = this.formatDate(quarterEnd);
                            break;
                        case 'last_quarter':
                            const lastQuarterStart = new Date(today.getFullYear(), today.getMonth() - 3, 1);
                            const lastQuarterEnd = new Date(today.getFullYear(), today.getMonth(), 0);
                            this.startDate = this.formatDate(lastQuarterStart);
                            this.endDate = this.formatDate(lastQuarterEnd);
                            break;
                        case 'this_year':
                            const yearStart = new Date(today.getFullYear(), 0, 1);
                            const yearEnd = new Date(today.getFullYear(), 11, 31);
                            this.startDate = this.formatDate(yearStart);
                            this.endDate = this.formatDate(yearEnd);
                            break;
                        case 'last_year':
                            const lastYearStart = new Date(today.getFullYear() - 1, 0, 1);
                            const lastYearEnd = new Date(today.getFullYear() - 1, 11, 31);
                            this.startDate = this.formatDate(lastYearStart);
                            this.endDate = this.formatDate(lastYearEnd);
                            break;
                    }

                    this.updateInputField();
                    this.selecting = false;

                    if (period) {
                        @this.call('setPeriod', period);
                    }
                },

                resetToToday() {
                    const today = new Date();
                    this.startDate = this.formatDate(today);
                    this.endDate = this.formatDate(today);
                    this.updateInputField();
                    this.selecting = false;
                    @this.call('resetToToday');
                },

                updateInputField() {
                    const input = document.getElementById('{{ $name }}');
                    if (this.startDate && this.endDate) {
                        input.value = this.formattedRange;
                    }
                },

                formatDate(date) {
                    const year = date.getFullYear();
                    const month = (date.getMonth() + 1).toString().padStart(2, '0');
                    const day = date.getDate().toString().padStart(2, '0');
                    return `${year}-${month}-${day}`;
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        .daterangepicker-container {
            position: absolute;
            z-index: 1000;
            background: white;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            border-radius: 8px;
            margin-top: 5px;
            width: 650px;
            max-width: 95vw;
        }

        .form-floating {
            position: relative;
        }

        .period-btn {
            background: none;
            border: none;
            padding: 6px 12px;
            text-align: left;
            color: #495057;
            border-radius: 4px;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            width: 100%;
        }

        .period-btn:hover {
            background-color: rgba(32, 107, 196, 0.05);
            color: #206bc4;
        }

        .vr {
            width: 1px;
            background-color: rgba(0,0,0,0.1);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 2px;
            margin-top: 10px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            padding: 8px;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s ease;
            position: relative;
        }

        .calendar-day:hover {
            background-color: rgba(32, 107, 196, 0.1);
        }

        .calendar-day.in-range {
            background-color: rgba(32, 107, 196, 0.1);
        }

        .calendar-day.start-date,
        .calendar-day.end-date {
            background-color: #206bc4;
            color: white;
            font-weight: 600;
        }

        .calendar-day.selected {
            background-color: #206bc4;
            color: white;
            font-weight: 600;
        }

        .calendar-day.today {
            border: 1px solid #206bc4;
            font-weight: 600;
        }

        .calendar-day.text-muted {
            color: #adb5bd !important;
        }

        .calendar-weekday {
            font-weight: 600;
            padding: 8px;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .daterangepicker-container .flex-row {
                flex-direction: column !important;
            }
            .period-ranges {
                width: 100% !important;
            }
            .vr {
                display: none;
            }
        }
    </style>
</div>
