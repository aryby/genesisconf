@extends('pages.layout')

@section('title', 'GENESIS 2027 - Author Instructions')
@section('page-title', 'Author Instructions')
@section('page-intro', 'These instructions apply to all submissions to GENESIS 2027. Papers that do not follow them may be returned to the authors without review.')

@section('page-content')
    <h3>1. General requirements</h3>
    <ul>
        <li>Submissions must be original, unpublished and not under review elsewhere.</li>
        <li>Full papers for the proceedings (regular papers and doctoral option D) and option C papers are written in English; option B papers are written in French; option A abstracts may be written in English, French or Arabic.</li>
        <li>All files are submitted as PDF through <a href="https://www.genesisconf.org/submission" target="_blank" rel="noopener noreferrer">www.genesisconf.org/submission</a>.</li>
    </ul>

    <h3>2. Length and format</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr><th>Type</th><th>Length</th><th>Template</th></tr>
            </thead>
            <tbody>
                <tr><td>Full paper (proceedings, option D)</td><td>Maximum 12 pages, including references and appendices</td><td>Proceedings template (Word or LaTeX)</td></tr>
                <tr><td>Option C paper (national journal)</td><td>8–25 pages</td><td>Proceedings template, adapted later to the journal</td></tr>
                <tr><td>Option B paper (collective book, French)</td><td>10–20 pages</td><td>Collective-book template (to be announced)</td></tr>
                <tr><td>Option A abstract</td><td>300–500 words</td><td>Abstract template (to be announced)</td></tr>
            </tbody>
        </table>
    </div>
    <p>Do not change margins, fonts or spacing in the templates. Papers over the page limit are not reviewed.</p>

    <h3>3. Manuscript structure</h3>
    <ol>
        <li><strong>Title:</strong> concise and informative, without abbreviations.</li>
        <li><strong>Authors and affiliations:</strong> full names, laboratory, institution, city, country and e-mail for each author; mark the corresponding author. Remove all author information from the review version.</li>
        <li><strong>Abstract:</strong> 150–250 words stating the objective, method, main results and contribution.</li>
        <li><strong>Keywords:</strong> 4–6 keywords that are not already in the title.</li>
        <li><strong>Body:</strong> introduction (problem, objectives and contribution), related work, methodology, results, discussion (implications and limitations) and conclusion with future work.</li>
        <li><strong>Acknowledgements and funding:</strong> camera-ready version only.</li>
        <li><strong>References.</strong></li>
    </ol>

    <h3>4. Anonymization for double-blind review</h3>
    <ul>
        <li>Remove author names, affiliations, acknowledgements and funding details.</li>
        <li>Cite your own previous work in the third person (for example, “Smith et al. [3] showed…”), not “in our previous work”.</li>
        <li>Remove identifying information from file properties, figures, URLs and data repositories.</li>
    </ul>

    <h3>5. Figures, tables and equations</h3>
    <ul>
        <li>Number figures and tables consecutively and refer to each in the text.</li>
        <li>Place figure captions below figures and table captions above tables.</li>
        <li>Use figures at a resolution of at least 300 dpi, readable in black and white.</li>
        <li>Number display equations and define all symbols.</li>
        <li>Only use figures and data you have the right to publish; cite the source of any reused material.</li>
    </ul>

    <h3>6. References</h3>
    <ul>
        <li>Use the reference style of the proceedings template (numbered style, such as [1], [2]; to be confirmed with the publisher).</li>
        <li>Every reference cited in the text must appear in the list, and vice versa.</li>
        <li>Give DOIs where available. Prefer peer-reviewed sources and limit self-citations.</li>
    </ul>

    <h3>7. Research ethics and use of AI</h3>
    <ul>
        <li>Studies with human participants must state how informed consent was obtained and, where required, ethics approval.</li>
        <li>Generative AI tools may not be listed as authors. Any use beyond language editing must be described in the methodology or acknowledgements; authors remain responsible for all content.</li>
        <li>Similarity above 20% leads to rejection.</li>
    </ul>

    <h3>8. Camera-ready version (by 23 May 2027)</h3>
    <ul>
        <li>Address all reviewers’ comments and attach a short response letter.</li>
        <li>Add author names, affiliations, acknowledgements and funding.</li>
        <li>Upload the final PDF and source files (Word or LaTeX ZIP), plus the signed copyright or licence-to-publish form.</li>
        <li>After the camera-ready deadline, no change to the title or author list is accepted.</li>
    </ul>

    <h3>9. Presentation at the conference</h3>
    <ul>
        <li>Oral presentations: 10 minutes plus 5 minutes of questions. Use a 16:9 slide format; bring your slides on a USB key or send them to <a href="mailto:submission@genesisconf.org">submission@genesisconf.org</a> by 8 June 2027.</li>
        <li>Online presentations (if hybrid sessions are confirmed): test your connection in advance and keep your camera on.</li>
        <li>Option A abstracts are presented in the same sessions, in English, French or Arabic as submitted.</li>
        <li>A paper that is not presented by one of its authors is not published.</li>
    </ul>

    <div class="well">
        <h4>Templates and downloads</h4>
        <p>Proceedings template (Word or LaTeX), collective-book template, abstract template, copyright form and slide template will be linked here when available.</p>
        <p>Call for Papers flyer (PDF): link to be provided.</p>
        <a class="btn btn-primary" href="https://www.genesisconf.org/submission" target="_blank" rel="noopener noreferrer">Submit a paper</a>
    </div>
@endsection
