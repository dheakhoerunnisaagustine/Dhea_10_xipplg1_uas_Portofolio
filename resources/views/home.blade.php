@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')

<nav id="navbar-example2" class="navbar navbar-expand-lg shadow-sm" style="background-color:#FDABF4;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">PORTOFOLIO</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading1">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading2">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading3">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading4">Experience</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading5">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading6">Contacts</a></li>
      </ul>
    </div>
  </div>
</nav>

<div data-bs-spy="scroll"
     data-bs-target="#navbar-example2"
     class="scrollspy-example"
     style="height:550px; overflow:auto;"
     tabindex="0">

  <!-- HOME -->
  <section id="scrollspyHeading1" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FABAF2);">
    <div class="container">
      <div class="row align-items-center">

        <div class="col-md-6 text-start">
          <h2>Hello, I'm {{ $profile->name ?? 'Dhea' }}</h2>
          <p>Welcome to my portfolio</p>
        </div>

        <div class="col-md-6 text-center">
          @if($profile && $profile->photo_profile)
              <img src="{{ asset('storage/' . $profile->photo_profile) }}"
                   style="width:220px; height:220px; object-fit:cover; border-radius:50%; transition:0.3s;"
                   onmouseover="this.style.transform='scale(1.05)'"
                   onmouseout="this.style.transform='scale(1)'">
          @else
              <img src="{{ asset('images/foto-akila.jpg') }}"
                   style="width:220px; height:220px; object-fit:cover; border-radius:50%;">
          @endif
        </div>

      </div>
    </div>
  </section>

  <!-- PROFILE -->
  <section id="scrollspyHeading2" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FDABF4);">
    <div class="container text-center">
      <h3>Profile</h3>
      <p>{{ $profile->username ?? '-' }}</p>
      <p>{{ $profile->short_bio ?? '-' }}</p>
      <p>{{ $profile->professional_vission ?? '-' }}</p>
      <p>{{ $profile->mission ?? '-' }}</p>
      <p>{{ $profile->location ?? '-' }}</p>
      <p>{{ $profile->date_of_birth ?? '-' }}</p>
    </div>
  </section>

  <!-- SKILLS -->
  <section id="scrollspyHeading3" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FABAF2);">
  <div class="container text-center">
    <h3>Skills</h3>

    <div class="row mt-4">

      @forelse ($skills as $skill)
        <div class="row mt-4 justify-content-center">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-body">

              <p><strong>Skill:</strong> {{ $skill->skill_name }}</p>
              <p><strong>Level:</strong> {{ $skill->proficiency_level }}</p>
              <p><strong>Category:</strong> {{ $skill->category }}</p>

            </div>
          </div>
        </div>
      @empty
        
      @endforelse

    </div>

  </div>
</section>

  <!-- EXPERIENCE -->
  <section id="scrollspyHeading4" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FDABF4);">
    <div class="container text-center">
      <h3>Experience</h3>

      @forelse ($experiences as $experience)
        <p>{{ $experience->position_title }}</p>
        <p>{{ $experience->organization_name }}</p>
        <p>{{ $experience->start_date }}</p>
        <p>{{ $experience->end_date }}</p>
       
      @empty
        
      @endforelse

    </div>
  </section>

  <!-- PROJECT -->
  <section id="scrollspyHeading5" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FABAF2);">
    <div class="container text-center">
      <h3>Projects</h3>

      @forelse ($projects as $project)
        <div class="mb-3 p-3 shadow-sm bg-white rounded">
          <p>{{ $project->project_title }}</p>
          <p>{{ $project->project_name }}</p>
          <p>{{ $project->client_name }}</p>
          <p>{{ $project->role }}</p>
          <p>{{ $project->start_date }}</p>
          <p>{{ $project->is_ongoing }}</p>
          <p>{{ $project->description }}</p>
          <p>{{ $project->end_date }}</p>
          <p>{{ $project->technologies }}</p>
          <p>{{ $project->github_url }}</p>
          <p>{{ $project->project_url }}</p>
          <p>{{ $project->thumbnail }}</p>
        </div>
      @empty
        <p>No projects yet</p>
      @endforelse

    </div>
  </section>

  <!-- CONTACT -->
  <section id="scrollspyHeading6" class="py-5 text-dark" style="background: linear-gradient(to bottom, #FDABF4);">
    <div class="container text-center">
      <h3>Contacts</h3>

      <p>{{ $contacts->contact_value }}</p>
      <p>{{ $contacts->contact_type }}</p>
      

    </div>
  </section>

</div>

@endsection