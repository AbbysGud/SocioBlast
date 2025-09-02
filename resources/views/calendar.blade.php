<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar Page</title>

    <link href="{{ secure_asset('css/components.css') }}" rel="stylesheet">
    <link href="{{ secure_asset('css/content.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.10.7/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.10.7/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.10.7/plugin/timezone.js"></script>
</head>
<body>
    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Navigation Bar -->
    @include('components.navbar')

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="main container m-4">
            <!-- Top Row (Date Range Selector) -->
            <div class="top-row d-flex justify-content-between align-items-center">
                <div class="calendar-wrapper">
                    <button class="calendar-btn" id="prev-week">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="calendar-date" id="selected-week">Week of 2024-12-01</span>
                    <button class="calendar-btn" id="next-week">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <div class="search-container">
                    <div class="view-dropdown">
                        <select id="view-type" class="form-select w-auto" aria-label="Select view type">
                            <option value="week" selected>Weekly</option>
                            <option value="month">Monthly</option>
                            <option value="year">Yearly</option>
                            {{-- <option value="day">Day</option> --}}
                        </select>
                    </div>
                </div>


                {{-- <div class="search-container">
                    <form action="{{ route('calendar.search') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control w-auto" placeholder="Search posts..." aria-label="Search">
                        <button type="submit" class="btn btn-outline-dark">Search</button>
                    </form>
                </div> --}}
            </div>

            <div class="row" id="calendar-row">
                <!-- Posts for selected week will go here -->
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>

    <script>
        // Initialize day.js plugin
        dayjs.extend(dayjs_plugin_relativeTime);

        const selectedWeekElement = document.getElementById('selected-week');
        const calendarRow = document.getElementById('calendar-row');
        const viewTypeDropdown = document.getElementById('view-type');

        let currentView = 'week'; // Default to 'week' view

        function fetchPostsForDateRange(startDate, endDate) {
            console.log(startDate, endDate);
            fetch(`/api/posts/week?start_date=${startDate.toISOString().slice(0, 10)}&end_date=${endDate.toISOString().slice(0, 10)}&user_id={{ auth()->id() }}`)
                .then(response => response.json())
                .then(posts => {
                    let postsHTML = '';
                    if (posts.length > 0) {
                        posts.forEach(post => {
                            const formattedDate = dayjs(post.created_at).fromNow(); // Format date as "X ago"
                            console.log(post)
                            postsHTML += `
                                <div class="col-12">
                                    <div class="post-socio mb-4">
                                        <div class="card border-light" style="border-radius: 25px !important">
                                            <div class="card-body" style="padding: 25px !important;">
                                                <div class="d-flex align-items-center">
                                                    <div class="profile-image">
                                                        <img src="{{ auth()->user()->profile_picture
                                                                    ? asset('storage/' . auth()->user()->profile_picture)
                                                                    : secure_asset('images/default_profile.jpg') }}" alt="Profile Image">
                                                        <div class="social-logo">
                                                            <img src="/images/icons/socio_icon.png" alt="Social Media Logo">
                                                        </div>
                                                    </div>
                                                    <div class="ms-3">
                                                        <p class="mb-0"><strong>{{ auth()->user()->name
                                                                    ? auth()->user()->name
                                                                    : "Your Username Here" }}</strong></p>
                                                        <p class="text-muted mb-0">${formattedDate}</p>
                                                    </div>
                                                </div>
                                                <p class="card-text mt-3">${post.caption}</p>
                                            </div>
                                        </div>
                                        <div class="image-post">
                                            <img src="/storage/${post.media_path}" alt="Preview">
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        postsHTML = '<p>No posts found for this period.</p>';
                    }
                    calendarRow.innerHTML = postsHTML;
                })
                .catch(error => console.error('Error fetching posts:', error));
        }

        function getCurrentWeekStartDate() {
            let currentDate = new Date();
            let day = currentDate.getDay();
            let diff = currentDate.getDate() - day + (day == 0 ? -6 : 1); // Adjust for Monday start
            currentDate.setDate(diff);
            currentDate.setHours(0, 0, 0, 0);
            return currentDate;
        }

        function getCurrentMonthStartDate() {
            let currentDate = new Date();
            currentDate.setDate(1); // Set to the 1st of the month
            currentDate.setHours(0, 0, 0, 0);
            return currentDate;
        }

        function getCurrentDayDate() {
            let currentDate = new Date();
            currentDate.setHours(0, 0, 0, 0); // Set time to midnight
            return currentDate;
        }

        function getCurrentYearStartDate() {
            let currentDate = new Date();
            currentDate.setMonth(0); // Set to January
            currentDate.setDate(1); // Set to the 1st day
            currentDate.setHours(0, 0, 0, 0);
            return currentDate;
        }

        let currentWeekStartDate = getCurrentWeekStartDate();
        let currentMonthStartDate = getCurrentMonthStartDate();
        let currentDayDate = getCurrentDayDate();
        let currentYearStartDate = getCurrentYearStartDate();

        function updateCalendarDisplay() {
            let startOfPeriod, endOfPeriod, periodDisplay;

            if (currentView === 'week') {
                startOfPeriod = currentWeekStartDate;
                endOfPeriod = new Date(startOfPeriod);
                endOfPeriod.setDate(startOfPeriod.getDate() + 6); // Week end

                periodDisplay = `Week of ${startOfPeriod.toLocaleDateString('en-ID')} to ${endOfPeriod.toLocaleDateString('en-ID')}`;
            } else if (currentView === 'month') {
                startOfPeriod = currentMonthStartDate;
                endOfPeriod = new Date(startOfPeriod);
                endOfPeriod.setMonth(startOfPeriod.getMonth() + 1); // Next month
                endOfPeriod.setDate(0); // Last day of the month

                periodDisplay = `${startOfPeriod.toLocaleString('default', { month: 'long' })} ${startOfPeriod.getFullYear()}`;
            } else if (currentView === 'day') {
                startOfPeriod = currentDayDate;
                endOfPeriod = new Date(startOfPeriod);

                periodDisplay = `${startOfPeriod.toLocaleDateString('en-ID')}`;
            }  else if (currentView === 'year') {
                startOfPeriod = currentYearStartDate;
                endOfPeriod = new Date(startOfPeriod);
                endOfPeriod.setFullYear(startOfPeriod.getFullYear() + 1); // Next year
                endOfPeriod.setDate(0); // Last day of the year

                periodDisplay = `Year ${startOfPeriod.getFullYear()}`;
            }

            selectedWeekElement.textContent = periodDisplay;
            fetchPostsForDateRange(startOfPeriod, endOfPeriod);
        }

        viewTypeDropdown.addEventListener('change', (event) => {
            currentView = event.target.value;
            updateCalendarDisplay();
        });

        document.getElementById('prev-week').addEventListener('click', () => {
            if (currentView === 'week') {
                currentWeekStartDate.setDate(currentWeekStartDate.getDate() - 7);
            } else if (currentView === 'month') {
                currentMonthStartDate.setMonth(currentMonthStartDate.getMonth() - 1);
            } else if (currentView === 'day') {
                currentDayDate.setDate(currentDayDate.getDate() - 1);
            } else if (currentView === 'year') {
                currentYearStartDate.setFullYear(currentYearStartDate.getFullYear() - 1);
            }
            updateCalendarDisplay();
        });

        document.getElementById('next-week').addEventListener('click', () => {
            if (currentView === 'week') {
                currentWeekStartDate.setDate(currentWeekStartDate.getDate() + 7);
            } else if (currentView === 'month') {
                currentMonthStartDate.setMonth(currentMonthStartDate.getMonth() + 1);
            } else if (currentView === 'day') {
                currentDayDate.setDate(currentDayDate.getDate() + 1);
            } else if (currentView === 'year') {
                currentYearStartDate.setFullYear(currentYearStartDate.getFullYear() + 1);
            }
            updateCalendarDisplay();
        });

        updateCalendarDisplay();
    </script>
</body>
</html>
