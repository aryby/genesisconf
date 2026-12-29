      <div class="row-fluid">
          <div class="">
              <div class="">
                  <h4 class="top0"><strong>{{ $about->title }} </strong></h4>

                  {!! $about->content !!}
                  <p class="alert-info"><strong>Objectives:</strong></p>
                  <ul class="list-unstyled">
                      @foreach ($about->objectives as $objective)
                          <li style="margin-left: 20px;"> <strong>{{ $objective }}</strong></li>
                      @endforeach
                  </ul>
              </div>
              <br>
              <div class="clearfix"></div>

              <div class="">
                  <h4 class="alert-info"><strong>Who Should Attend</strong></h4>
                  <p>
                      {!! $about->who_should_attend !!}
                  </p>
                  <div class="clearfix"></div>
                 
              </div>

              <div class="row-fluid top25">
                  <div class="panel1">
                      <div class="span11">
                          <h4><strong>{{ $about->about_the_host_title }}</strong></h4>
                          <p>
                              <span class="top0">
                                  <img src="{{ filled($header->logo) ? asset('storage/'.$header->logo) : asset('img/logo/lgo.jpg') }}" width="200" height="50"
                                      align="left" hspace="10" alt="logo">
                              </span>
                              {!! $about->about_the_host_content !!}
                          </p>
                          
                      </div>
                      <div class="clearfix"></div>
                  </div>
              </div>
          </div>
      </div>
