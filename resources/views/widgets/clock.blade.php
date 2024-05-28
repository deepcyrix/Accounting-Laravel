
  <div class="d-flex justify-content-between">
  <div>
      {{-- <h1 class="greeting mb-0">{{ auser()->client->name }}</h1> --}}
      <span class="date">{{ $officialDate }},</span> <span class="day">{{$weekday}}</span>
  </div>
    <div class="time">
      <h1 class="mb-0">
        <a href="https://time.is/Manila" id="time_is_link" rel="nofollow" style="font-size:28px"></a>
        <span class="pe-none" id="Quezon_City_z42c" style="font-size:28px"></span>
        <script src="//widget.time.is/t.js"></script>
        <script>
        time_is_widget.init({Quezon_City_z42c:{time_format:"12hours:minutesAMPM"}});
        </script>
      </h1>
    <span class="country float-end">Philippines</span>
  </div>
  </div>