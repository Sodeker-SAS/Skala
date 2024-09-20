@extends('layouts.velzon.master')
@section('title', 'Calendario')
@section('content_header')
    Calendario Prueba
@stop

@section('content')
    <div  id="app" style="padding: 1%;">
        <div class="row">
            <div class="col-4">
                <div class="container">
                    <div class="calendar">
                        <div class="header">
                            <div class="month"></div>
                            <div class="btns">
                                <div class="btn today-btn">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <div class="btn prev-btn">
                                    <i class="fas fa-chevron-left"></i>
                                </div>
                                <div class="btn next-btn">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                        <div class="weekdays">
                            <div class="day">Dom</div>
                            <div class="day">Lun</div>
                            <div class="day">Mar</div>
                            <div class="day">Mie</div>
                            <div class="day">jue</div>
                            <div class="day">Vie</div>
                            <div class="day">Sab</div>
                        </div>  
                <div class="days">
                    <!-- lets add days using js -->
                </div>

            </div>
        </div>
    </div>
</div>
</div>
@stop

@section('css')  

    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        @import url(https://fonts.googleapis.com/css?family=Poppins:100,100italic,200,200italic,300,300italic,regular,italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic);
        :root {
            --primary-color: #89c2d9;
            --text-color: #1d1d1d;
            --bg-color: #f1f1fb;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background-color: #fff;
        }
        .container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .calendar {
            width: 100%;
            max-width: 600px;
            padding: 30px 20px;
            border-radius: 10px;
            background-color: #f9f9fa;
        }
        .calendar .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ccc;
        }       
        .calendar .header .month {
            display: flex;
            align-items: center;
            font-size: 20px;
            font-weight: 600;
            color: var(--text-color);
        }
        .calendar .header .btns {
            display: flex;
            gap: 10px;
        }
        .calendar .header .btns .btn {
            width: 50px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            color: #fff;
            background-color: var(--primary-color);
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        /* .calendar .header .btns .btn:hover {
            background-color: #db0933;
            transform: scale(1.05);
        } */
        .weekdays {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .weekdays .day {
            width: calc(100% / 7 - 10px);
            text-align: center;
            font-size: 16px;
            font-weight: 600;
        }
        .days {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .days .day {
            width: calc(100% / 7 - 10px);
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 400;
            color: var(--text-color);
            background-color: #fff;
            transition: all 0.3s;
        }
        /* .days .day:not(.next):not(.prev):hover {
            color: #fff;
            background-color: var(--primary-color);
            transform: scale(1.05);
        } */
        .days .day.today {
            color: #fff;
            background-color: var(--primary-color);
        }
        .days .day.troquelado {
            color: #fff;
            background-color: blue;
        }
        .days .day.next,
        .days .day.prev {
            color: #ccc;    
        }

        /* Credits */
        .credits a {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 14px;
            color: #aaa;
        }
        .credits span {
            color: var(--primary-color);
        }
    </style>

@stop

@section('js')

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    {{-- librerias extgernas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="/js/global.js"></script> 

    <script>
        const daysContainer = document.querySelector(".days");
        const nextBtn = document.querySelector(".next-btn");
        const prevBtn = document.querySelector(".prev-btn");
        const month = document.querySelector(".month");
        const todayBtn = document.querySelector(".today-btn");
        let selectedDays = [];
      
        const months = [
          "Enero",
          "Febrero",
          "Marzo",
          "Abril",
          "Mayo",
          "Junio",
          "Julio",
          "Agosto",
          "Septiembre",
          "Octubre",
          "Noviembre",
          "Diciembre",
        ];
      
        const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
      
        const date = new Date();
        let currentMonth = date.getMonth();
        let currentYear = date.getFullYear();
      
        function renderCalendar() {
          date.setDate(1);
          const firstDay = new Date(currentYear, currentMonth, 1);
          const lastDay = new Date(currentYear, currentMonth + 1, 0);
          const lastDayIndex = lastDay.getDay();
          const lastDayDate = lastDay.getDate();
          const prevLastDay = new Date(currentYear, currentMonth, 0);
          const prevLastDayDate = prevLastDay.getDate();
          const nextDays = 7 - lastDayIndex - 1;
      
          month.innerHTML = `${months[currentMonth]} ${currentYear}`;
      
          let daysHTML = "";
      
          for (let x = firstDay.getDay(); x > 0; x--) {
            daysHTML += `<div class="day prev">${prevLastDayDate - x + 1}</div>`;
          }
          

          for (let i = 1; i <= lastDayDate; i++) {
            if (
              i === new Date().getDate() &&
              currentMonth === new Date().getMonth() &&
              currentYear === new Date().getFullYear()
            ) {
              if (selectedDays.includes(i)) {
                daysHTML += `<div class="day today selected" id="${i+'-'+currentMonth+'-'+currentYear}">${i}</div>`;
              } else {
                daysHTML += `<div class="day today" id="${i+'-'+currentMonth+'-'+currentYear}">${i}</div>`;
              }
            } else {
              if (selectedDays.includes(i)) {
                daysHTML += `<div class="day selected" id="${i+'-'+currentMonth+'-'+currentYear}">${i}</div>`;
              } else {
                daysHTML += `<div class="day" id="${i+'-'+currentMonth+'-'+currentYear}">${i}</div>`;
              }
            }
          }
      
          for (let j = 1; j <= nextDays; j++) {
            daysHTML += `<div class="day next">${j}</div>`;
          }
      
          daysContainer.innerHTML = daysHTML;
      
          hideTodayBtn();
        }
      
        renderCalendar();
      
        nextBtn.addEventListener("click", () => {
          currentMonth++;
          if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
          }
          renderCalendar();
        });
      
        prevBtn.addEventListener("click", () => {
          currentMonth--;
          if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
          }
          renderCalendar();
        });
      
        todayBtn.addEventListener("click", () => {
          currentMonth = date.getMonth();
          currentYear = date.getFullYear();
          renderCalendar();
        });
      
        daysContainer.addEventListener("click", (event) => {
          const selectedDay = event.target;
          if (selectedDay.classList.contains("day")) {
            const dayNumber = parseInt(selectedDay.textContent);
            if (selectedDays.includes(dayNumber)) {
              selectedDays = selectedDays.filter((day) => day !== dayNumber);
              selectedDay.classList.remove("selected");
            } else {
              selectedDays.push(dayNumber);
              selectedDay.classList.add("selected");
            }
          }
        });
      
        function hideTodayBtn() {
          if (
            currentMonth === new Date().getMonth() &&
            currentYear === new Date().getFullYear() &&
            selectedDays.length === 0
          ) {
            todayBtn.style.display = "none";
          } else {
            todayBtn.style.display = "flex";
          }
        }

        document.addEventListener("DOMContentLoaded", () => {
  const days = document.querySelectorAll(".day");
  const year = 2023;
  const month = 5; // Junio (los meses se indexan desde 0, por lo que 5 representa junio)

  days.forEach((day) => {
    const dayNumber = parseInt(day.textContent);
    if (
      dayNumber === 28 &&
      currentMonth === month &&
      currentYear === year
    ) {
      selectedDays.push(dayNumber);
      day.classList.add("selected");
    }
    if (
      dayNumber === 29 &&
      currentMonth === month &&
      currentYear === year
    ) {
      selectedDays.push(dayNumber);
      day.classList.add("selected");
    }
    if (
      dayNumber === 30 &&
      currentMonth === month &&
      currentYear === year
    ) {
      selectedDays.push(dayNumber);
      day.classList.add("selected");
    }
  });
});

      </script>
@stop