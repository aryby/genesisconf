      <div class="row-fluid">
          <div class="">
              <div class="">
                  <h4 class="top0"><strong>{{ $committee->title }} </strong></h4>
              </div>
              <div>
                  <p class="alert-info"> Honorary Committee </p>

                  <table class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>Name</th>
                              <th>Position</th>
                          </tr>
                      </thead>
                      <tbody>
                          @isset($honorary)
                              @foreach ($honorary as $hon)
                                  <tr>
                                      <td>{{ $hon->name }}</td>
                                      <td>{{ $hon->position }}</td>
                                  </tr>
                              @endforeach
                          @endisset
                      </tbody>
                  </table>
              </div>
              <div>
                  <p class="alert-info"> Co-Chairs Committee </p>
                  @foreach ($cochaires as $chaire)
                      <p> {{ $chaire->name }}, {{ $chaire->affiliation }}</p>
                  @endforeach
              </div>
              <div class="clearfix"></div>
              <div>
                  <p class="alert-info"> Steering Committee </p>
                  <table class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>Name</th>
                              <th>Affiliation</th>
                          </tr>
                      </thead>
                      <tbody>
                          @isset($steering)
                              @foreach ($steering as $stee)
                                  <tr>
                                      <td>{{ $stee->name }}</td>
                                      <td>{{ $stee->affiliation }}</td>
                                  </tr>
                              @endforeach
                          @endisset
                      </tbody>
                  </table>
              </div>

              <div class="clearfix"></div>
              <div>
                  <p class="alert-info"> Organizing Committee </p>
                  <table class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>Name</th>
                              <th>Affiliation</th>
                          </tr>
                      </thead>
                      <tbody>
                          @isset($organizing)
                              @foreach ($organizing as $orga)
                                  <tr>
                                      <td>{{ $orga->name }}</td>
                                      <td>{{ $orga->affiliation }}</td>
                                  </tr>
                              @endforeach
                          @endisset
                      </tbody>
                  </table>
              </div>
              <div class="clearfix"></div>
              <div>
                  <p class="alert-info"> International Scientific Committee </p>
                  <table class="table table-bordered table-striped">
                      <thead>
                          <tr>
                              <th>Name</th>
                              <th>Institution</th>
                              <th>Country</th>
                          </tr>
                      </thead>
                      <tbody>
                          @isset($scientific)
                              @foreach ($scientific as $scien)
                                  <tr>
                                      <td>{{ $scien->name }}</td>
                                      <td>{{ $scien->institution }}</td>
                                      <td>{{ $scien->country }}</td>
                                  </tr>
                              @endforeach
                          @endisset
                      </tbody>
                  </table>
              </div>
              <span class="top0">
                  <img src="{{ asset('img/logo/news.gif') }}" width="22" height="14"></span>
              {{ $committee->notes }}



          </div>
      </div>
