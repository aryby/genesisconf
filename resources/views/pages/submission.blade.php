@extends('pages.layout')

@section('title', 'GENESIS 2027 - Submission & Review')
@section('page-title', 'Submission & Review')
@section('page-intro')
    Submit your paper through the GENESIS 2027 submission form. Every paper receives at least two independent double-blind reviews.
@endsection

@section('page-content')
    <p><a class="btn btn-primary" href="{{ route('submission.create') }}">Submit your paper</a>
        <a class="btn" href="{{ route('author-instructions') }}">Author guide</a></p>

    <h3>How to submit</h3>
    <ol>
        <li>Click “Submit your paper” and complete the submission form. A new author account is created for the first author if needed.</li>
        <li>Choose “GENESIS 2027” and select “New submission”.</li>
        <li>Enter the title, abstract (maximum 250 words), 4–6 keywords and the track that best fits your paper.</li>
        <li>Add all co-authors with their affiliations and e-mail addresses; this information is hidden from reviewers.</li>
        <li>Upload the anonymized PDF prepared with the conference template.</li>
        <li>Confirm and submit. You will receive a confirmation e-mail with your paper ID.</li>
    </ol>
    <div class="well">
        <h4>Doctoral students</h4>
        <p>At submission, select participation option A, B, C or D. Option E (attendance only) requires registration but no paper submission. Option A submits an abstract in English, French or Arabic; abstracts are reviewed for relevance and quality and are not published.</p>
    </div>

    <h3>Submission information and files</h3>
    <p>The online form collects your participant category, submission type, language, conference track, paper title (up to 200 characters), abstract, and 4–6 keywords. Paper abstracts should be 150–250 words; option A abstracts should be 300–500 words.</p>
    <p>Provide each author’s name, e-mail, affiliation, country and corresponding-author status. The submitting author is pre-filled from the account and may be edited. The form supports up to eight authors, reordering, and marking a shared affiliation. Exactly one corresponding author is required, author e-mails must be unique, and all authors receive a confirmation e-mail. Changes to the author list may be requested until 23 May 2027 with the agreement of all authors.</p>
    <ul>
        <li><strong>Anonymized manuscript:</strong> PDF only, maximum 10 MB; required except for option A.</li>
        <li><strong>Source file:</strong> DOCX or ZIP of LaTeX, maximum 20 MB; optional at initial submission and requested again at camera-ready stage.</li>
    </ul>
    <p>Before submitting, authors confirm that the work is original and not under review elsewhere, that the manuscript is anonymized, that it may be checked by similarity-detection software, that at least one author will register and present, and that personal data may be processed for the conference. An optional field is provided to disclose generative AI use, along with an anti-spam check.</p>
    <p>After submission, the confirmation e-mail provides the paper ID and indicates that decisions are expected by 30 April 2027. Authors can follow the status by signing into the platform. Questions: <a href="mailto:submission@genesisconf.org">submission@genesisconf.org</a>.</p>

    <h3>Review process</h3>
    <ol>
        <li><strong>Initial check:</strong> Program Chairs check scope, template, length and anonymization. Out-of-scope or non-compliant papers may be rejected without review (desk rejection).</li>
        <li><strong>Similarity check:</strong> each submission is screened. Papers above 20% overall similarity, or with significant overlap from a single source, are rejected.</li>
        <li><strong>Double-blind peer review:</strong> each paper is assessed by at least two members of the International Scientific Committee or external reviewers; a third review is sought if opinions conflict.</li>
        <li><strong>Evaluation criteria:</strong> originality, relevance to conference themes, scientific and technical quality, clarity of presentation and quality of references.</li>
        <li><strong>Decision:</strong> accept, accept with minor revisions, major revisions or reject. Authors receive the decision and reviewers’ comments through the platform.</li>
    </ol>

    <h3>Ethics and conflicts of interest</h3>
    <p>Reviewers must declare conflicts of interest and keep submissions confidential. Authors must disclose generative AI use in line with the publisher’s policy. Duplicate submission, fabrication and plagiarism lead to rejection and may be reported to the authors’ institutions.</p>
    <p>Papers co-authored by a Conference Chair or Program Chair are assigned and decided by an independent Scientific Committee member with no conflict of interest; the authors have no access to their own reviews or reviewer identities. Committee members may not review papers from their own institution or laboratory. The proportion of accepted papers authored by organizing committee members will be kept at or below 10% and stated in the proceedings preface.</p>

    <h3>For reviewers</h3>
    <p>Reviewers access assigned papers via LOGIN on the submission platform. Reviews are due within two weeks of assignment. Interested in reviewing? Contact <a href="mailto:submission@genesisconf.org">submission@genesisconf.org</a>.</p>
@endsection
