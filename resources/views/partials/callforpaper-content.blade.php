      <div class="row-fluid">
          @php
              $header = \App\Models\HeaderSetting::query()->first();
         
                          $importantDates = \App\Models\ImportantDate::query()->get();
                      @endphp
          <div class="span9">
          <div class="">
              <div class="">
                  <h4 class="top0"><strong>{{ $callforpaper->title }} </strong></h4>
              </div>
              <div>
                  {!! $callforpaper->content !!}

                  <br>

                  <p> </p>
              </div>

              <div class="row-fluid top25">
                  <div class="panel1">
                      <div class="span11">
                          <p>
                              <span class="top0">
<img src="{{ filled($header->logo) ? asset('storage/' . $header->logo) : asset('img/logo/lgo.jpg') }}"
                                      width="200" height="50" align="left" hspace="10" alt="logo">
                              </span>
                              <strong>{{ $callforpaper->welcom_contributions }}</strong>
                          </p>
                          <p>
                          <ul class="list-unstyled">
                              @foreach ($callforpaper->contributions as $objective)
                                  <li style="margin-left: 20px;"> <strong>{{ $objective }}</strong></li>
                              @endforeach
                          </ul>

                          </p>

                          <p>
                              <a href="#" target="_blank">
                                  <span class="top0">
                                    <img src="{{ asset('img/logo/news.gif') }}" width="22"
                                          height="14">
                                  </span> {{ $callforpaper->notes_contributions }}
                                  </span>
                              </a>
                          </p>
                      </div>
                      <div class="clearfix"></div>
                  </div>
              </div>


          </div>

          <div class="row-fluid top25">
              <div class="panel1">
                  <div class="span11">
                      <h4 class="top0"><strong>Conference tracks and topics</strong></h4>
                      {{-- tracktopics  --}}
                      @foreach ($tracktopics as $trk)
                          <p><span data-eleid="3">{{ $trk->track }}</span></p>

                          <div class="row" style="margin-left: 5px;">
                              <ul>
                                  @foreach ($trk->topics as $topc)
                                      <li>{{ $topc }}</li>
                                  @endforeach
                              </ul>
                          </div>
                      @endforeach


                      <a href="#" target="_blank">
                          <span class="top0"><img src="{{ asset('img/logo/hot.gif') }}" width="22"
                                  height="14"></span>
                          {{ $tracktopics[0]->notes }}
                      </a>
                      </p>


                  </div>
                  <div class="clearfix"></div>

              </div>
          </div>
          <div>
              <h4 class="alert-info"> {{ $participations[0]->generaltitle }} </h4>

              <table class="table table-bordered table-striped">
                  <thead>
                      <tr>
                          <th>Option</th>
                          <th>Language</th>
                          <th>What you submit</th>
                          <th>Publication</th>
                          <th>Fee</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach ($participations as $prtc)
                          <tr>
                              <td>{{ $prtc->option }}</td>
                              <td>{{ $prtc->language }}</td>
                              <td>{{ $prtc->submitype }}</td>
                              <td>{{ $prtc->publication }}</td>
                              <td>{{ $prtc->fee }}</td>
                          </tr>
                      @endforeach
                  </tbody>
              </table>
              <p class="alert-danger"> {{ $participations[0]->notes }} </p>
          </div>
          <p class="alert-info"> Important Dates </p>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($importantDates as $importantDate)
                    <tr>
                        <td>{{ $importantDate->title }}</td>
                        <td>{{ $importantDate->date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        All deadlines are 23:59 Casablanca time.
<ol>
        <p class="alert-info"><strong>Instructions for authors</strong></p>
<li>	Full papers must be written in English (options C and D, and all non-doctoral papers) or French (option B). Abstracts for option A may be written in English, French or Arabic.
</li><li>	Use the [conference proceedings template, to be announced] (LaTeX or Word), available at [link to template]. Papers not following the template will be returned without review.
</li><li>	Full papers must not exceed 12 pages in the proceedings template, including references and appendices.
</li><li>	Prepare an anonymized version for double-blind review: remove author names, affiliations, acknowledgements and self-identifying references.
</li><li>	Submit the PDF through the conference platform www.genesisconf.org/submission. Create an account via the LOGIN button if you do not have one.
</li><li>	A similarity check is run on every submission; papers with excessive overlap with published work are rejected.
</li><li>	At least one author of each accepted paper must register and present the paper at the conference for it to be included in the proceedings.
</li><li>	Camera-ready versions must address reviewers’ comments and include the signed publisher copyright/consent form.
</li>
<p>Templates and forms: <span style="text-decoration: underline;">Word template [link] </span> • <span style="text-decoration: underline;">LaTeX template [link] </span> • <span style="text-decoration: underline;">Copyright / licence-to-publish form [link] </span>
    (available once the proceedings publisher is confirmed).
</p><p style="font-weight:bold">Download: Call for Papers flyer (PDF) [link]</p>
</ol>
        </div>





        {{-- side bar --}}
          <div class="span3">
              <div class="titleborder">
                  <div>IMPORTANT DATES</div>
              </div>

              <div class="accordion">
                  <p>
                      
                      <strong>
                          @foreach ($importantDates as $importantDate)
                              @if ($loop->first)
                                  <img src="{{ asset('img/logo/hot.gif') }}" width="20" height="20">
                              @endif
                              {{ $importantDate->title }}: <br>
                              <span class="STYLE3">{{ $importantDate->date }}</span>
                              @if (!$loop->last)
                                  <br><br>
                              @endif
                          @endforeach
                      </strong>
                  </p>
                  <p>&nbsp;</p>
              </div>
          </div>
      </div>
