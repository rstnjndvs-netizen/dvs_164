<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ImmuCare</title>

    <link rel="stylesheet" href="style.css">

    <!-- Icons -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="app">

    <!-- HEADER -->
    <section class="hero">

        <div class="hero-left">

            <div class="brand">

    <img src="images/logo.png" alt="ImmuCare Logo" class="header-logo">

    <p class="ledger-text">Infant Immunization Ledger</p>

</div>


            <div class="welcome">
                <h2>Welcome,<br>Jodelle!</h2>
                <p>Healthy babies, brighter tomorrows.</p>
            </div>

        </div>


        <div class="hero-right">

            <div class="profile">
                <div class="avatar">
                    👩🏻
                </div>

                <div class="profile-text">
                    Profile
                    <i class="fa-solid fa-chevron-right"></i>
                </div>
            </div>


            <div class="theme-switch">
                <div class="sun">
                    <i class="fa-solid fa-sun"></i>
                </div>

                <div class="moon">
                    <i class="fa-solid fa-moon"></i>
                </div>
            </div>

        </div>


        <div class="baby-art">
            👶🏻🧸
        </div>

    </section>



    <!-- CALENDAR -->
    <section class="calendar-section">

        <div class="calendar-header">

            <div class="calendar-title">
                <i class="fa-solid fa-calendar-days"></i>
                <h2>September 2025</h2>
            </div>

            <div class="calendar-buttons">

                <button>
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>



        <!-- WEEK DAYS -->
        <div class="weekdays">

            <div class="pink">Sun</div>
            <div class="blue">Mon</div>
            <div class="green">Tue</div>
            <div class="pink">Wed</div>
            <div class="blue">Thu</div>
            <div class="green">Fri</div>
            <div class="pink">Sat</div>

        </div>



        <!-- CALENDAR DAYS -->
        <div class="calendar-grid">

            <div></div>

            <div>1</div>
            <div>2</div>
            <div>3</div>
            <div>4</div>
            <div>5</div>

            <div class="active-day">
                <span>6</span>
            </div>

            <div>7</div>
            <div>8</div>
            <div>9</div>
            <div>10</div>
            <div>11</div>
            <div>12</div>
            <div>13</div>

            <div>14</div>
            <div>15</div>
            <div>16</div>
            <div>17</div>
            <div>18</div>
            <div>19</div>
            <div>20</div>

            <div>21</div>
            <div>22</div>
            <div>23</div>
            <div>24</div>
            <div>25</div>
            <div>26</div>
            <div>27</div>

            <div>28</div>
            <div>29</div>
            <div>30</div>

            <div></div>
            <div></div>
            <div></div>
            <div></div>

        </div>







        <div class="status-grid">

            <!-- STATUS -->
            <div class="status-card green-card">

                <div class="card-icon green-icon">
                    <i class="fa-solid fa-syringe"></i>
                </div>

                <div class="card-text">

                    <h3>Vaccination<br>Status</h3>

                    <span class="status-label green-label">
                        Up to Date
                    </span>

                </div>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </div>



            <!-- REMINDERS -->
            <div class="status-card pink-card">

                <div class="card-icon pink-icon">
                    <i class="fa-solid fa-exclamation"></i>
                </div>

                <div class="card-text">

                    <h3>Reminders</h3>

                    <span class="status-label pink-label">
                        1 Due
                    </span>

                </div>

                <i class="fa-solid fa-chevron-right arrow"></i>

            </div>



         
           <!-- APPOINTMENT -->
<div class="status-card blue-card appointment-wide">

    <div class="card-icon blue-icon">
        <i class="fa-solid fa-calendar-days"></i>
    </div>

    <div class="card-text">

        <h3>Appointment</h3>

        <span class="status-label blue-label">
            Scheduled
        </span>

    </div>

    <i class="fa-solid fa-chevron-right arrow"></i>

</div>



    </section>



    <!-- BOTTOM NAV -->
    <nav class="bottom-nav">

        <a href="#">
            <i class="fa-solid fa-heart pink-nav"></i>
            <span>Notifications</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-clipboard-list pink-nav"></i>
            <span>Vaccination<br>Records</span>
        </a>

        <a href="#" class="active-nav">
            <div class="active-nav-icon">
                <i class="fa-solid fa-house"></i>
            </div>
            <span>Home</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-circle-plus blue-nav"></i>
            <span>Appointment</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-grip purple-nav"></i>
            <span>Settings</span>
        </a>

    </nav>

</div>

</body>
</html>