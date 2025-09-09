

<div class="section-title">
  <h2>About</h2>
  <p>Whatever you do, do it with all your heart AS for <b>GOD</b> and NOT for <b>humans</b></p>
</div>

<div class="row">
  <div class="col-lg-4">
    <img src="assets/img/profile.jpg" class="img-fluid" alt="">
  </div>

    @if ($profile->isEmpty())
    <p>No data found.</p>
@else
@foreach($profile as $profiles)
@if ($profiles->menu == 'about')
{!! $profiles->content !!}
@endif
@endforeach

@endif
  
  <p>
    I have studied at Multimedia Nusantara University, my first job experience was at Matrica Consulting Service with client Provincial Government of Jakarta as <b>Junior Web developer</b>
    , Then in 2017 I've moved to Myacico Global Indonesia as <b>Backend Developer</b> using Java SpringBoot
    until now I have been developing applications using either yii2, springboot, or quarkus.
    I am eager to learn new things to get another experiences, such as technological architecture or management.

  </p>
</div>