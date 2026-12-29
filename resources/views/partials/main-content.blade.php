<div class="row-fluid">
    <div class="span9">
        <div class="titleborder">
            <div>{{ $home->hero_title }} </div>
        </div>

        <div class="heightauto">
            <div class="list_carousel">
                <div class="clearfix"></div>

                <p align="justify">
                    <span class="text-info">
                        {{ $home->subtitle }}
                    </span>
                    <br>
                    <span class="alert-info">
                        {{ $home->date_place }}
                    </span>
                </p>

                <p align="justify">

                    {!! $home->welcome_text !!}
                </p>
            </div>
        </div>

        <div class="clearfix"></div>
        <div class="row-fluid top25">
            <div class="panel1">
                <div class="span11">
                    <h4 class="top0"><strong>Highlights</strong></h4>
                    <p class="text-muted">
                        {{ $home->subtitle }}
                    </p>
                    @include('partials.thematic-areas')
                </div>
                <div class="clearfix"></div>

            </div>
        </div>
       {{--  @include('partials.publication-support') --}}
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
    </div>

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
