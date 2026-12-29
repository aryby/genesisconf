@extends('pages.layout')
         @php
              $header = \App\Models\HeaderSetting::query()->first();
         
                          $importantDates = \App\Models\ImportantDate::query()->get();
                      @endphp
@section('title', 'GENESIS 2027 - Publication')
@section('page-title', 'Publication')


@section('page-content')

    <p class="alert-info" style="font-weight:bold">
            Selected GENESISCONF 2027 papers can be published as extended articles in three partner journals with confirmed special issues. Accepted full papers in English will be submitted for publication in a Scopus-indexed proceedings series.
    </p>
    <p>GENESIS 2027 offers authors three complementary publication routes, each with its own quality process:</p>
    <ol>
        <li><strong>Conference proceedings:</strong> English full papers accepted after double-blind review, registered and presented will be submitted for publication in a single proceedings volume. Each paper is expected to receive a DOI, and the volume will be submitted by the publisher for indexing in international databases such as Scopus.</li>
        <li><strong>Journal special issues:</strong> after the conference, the Program Committee selects the best papers based on reviewers’ scores and presentation quality. Authors are invited to submit an extended version to Symmetry (until 31 December 2027), IJEMD or IJIMDS.</li>
        <li><strong>Other doctoral outputs:</strong> a collective book for French papers and partner national journals for selected English papers (see doctoral options).</li>
    </ol>
    <p><strong>Indicative timeline:</strong> camera-ready papers by 23 May 2027; proceedings expected 3–6 months after the conference, depending on the publisher; special-issue invitations expected in July 2027.</p>


    <div class="row-fluid top25">
    <div class="panel1">
        <div class="span11">
            <h4 class="top0"><strong>Journal special issues (confirmed)</strong></h4>
            <p>
                <span class="top0">
                    <img src="{{ filled($header->logo) ? asset('storage/' . $header->logo) : asset('img/logo/lgo.jpg') }}" width="200" height="50" align="left" hspace="10" alt="Springer">
                </span>
                <strong>Authors of selected high-quality papers will be invited to submit an 
        extended version, typically with at least 30% new content. Extended papers go 
        through each journal’s own peer review..</strong>
            </p>
               <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Journal</th><th>Publisher</th><th>Fit</th><th>Link</th></tr></thead>
            <tbody>
                <tr>
                    <td>Symmetry, Special Issue “Symmetry for Machine Learning” (Guest Editors: Dr. Hicham Nouri and Dr. Nassera Habbat)</td>
                    <td>MDPI</td><td>AI, machine learning, deep learning, generative and explainable AI</td>
                    <td><a href="https://www.mdpi.com/journal/symmetry/special_issues/2GEG6767VA" target="_blank" rel="noopener noreferrer">Special issue</a></td>
                </tr>
                <tr>
                    <td>International Journal of Economic and Management Decisions (IJEMD), ISSN 3009-576X</td>
                    <td>Scientific Research Discovery</td><td>Economics, finance, entrepreneurship and strategic management</td>
                    <td><a href="https://ijemd.org" target="_blank" rel="noopener noreferrer">ijemd.org</a></td>
                </tr>
                <tr>
                    <td>International Journal of Intelligent Management and Data Systems (IJIMDS), ISSN 3119-6047</td>
                    <td>Scientific Research Discovery</td><td>Intelligent management, business intelligence and data-driven decision systems</td>
                    <td><a href="https://ijimds.org" target="_blank" rel="noopener noreferrer">ijimds.org</a></td>
                </tr>
            </tbody>
        </table>
    </div>
            
            <p>
                <a href="#" target="_blank">
                    <span class="top0"><img src="{{ asset('img/logo/news.gif') }}" 
                        width="22" height="14"></span> 
                        <strong>Disclosure:</strong> Guest Editors of the Symmetry Special Issue, Dr. 
        Hicham Nouri and Dr. Nassera Habbat, are also Co-Chairs of GENESIS 2027. 
        Extended papers are reviewed under the journal’s own editorial process. 
        Any submission authored by a Guest Editor is handled by an independent 
        journal editor.
                </a>
            </p>
                <p>Article processing charges follow each journal’s policy. For example, Symmetry charges an APC; IJEMD and IJIMDS are open access with APCs currently waived. Check each journal’s website for current terms.</p>

        </div>
        <div class="clearfix"></div>
    </div>
</div>




    <h3>Conference proceedings (planned)</h3>
    <p>Accepted, registered and presented full papers will be submitted for publication in a Scopus-indexed proceedings series. The series name will be announced once the publishing agreement is signed. Inclusion in the proceedings is subject to publisher approval. Indexing in databases such as Scopus is decided by those databases and is not guaranteed by the organizers.</p>
    <p>Wording note: proceedings are described as “will be submitted for publication” until the publisher confirms the agreement.</p>

    <h3>Two separate publication streams</h3>
    <ul>
        <li><strong>Indexed proceedings volume:</strong> only English full papers (regular papers and doctoral option D) accepted after double-blind review by at least two reviewers, registered and presented.</li>
        <li><strong>Other outputs:</strong> option A abstracts, option B French papers for the collective book, option C papers for national journals and option E attendance are handled separately and are never included in the proceedings volume.</li>
    </ul>
    <p>The number of submissions received, reviewed and accepted for the proceedings volume will be published on this page and in the proceedings preface after the review process. Target acceptance rate: 35% or lower.</p>

    <h3>Publication for doctoral participation options</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Option</th><th>Publication outlet</th></tr></thead>
            <tbody>
                <tr><td>A. Abstract only</td><td>No publication (presentation and certificate)</td></tr>
                <tr><td>B. French paper</td><td>Chapter in a collective book</td></tr>
                <tr><td>C. English paper – national journal</td><td>Submitted to partner national journals after their own review</td></tr>
                <tr><td>D. English paper – indexed publication</td><td>Submitted for publication in a Scopus-indexed proceedings series or a partner special issue</td></tr>
                <tr><td>E. Attendance only</td><td>No publication (certificate of attendance)</td></tr>
            </tbody>
        </table>
    </div>
    <h3>Conditions for publication</h3>
    <ul>
        <li>The paper has been accepted after double-blind peer review.</li>
        <li>At least one author has registered and paid by 23 May 2027.</li>
        <li>The paper is presented at the conference by one of its authors.</li>
        <li>The camera-ready version follows the publisher’s template and includes the signed copyright or licence form.</li>
    </ul>
@endsection
