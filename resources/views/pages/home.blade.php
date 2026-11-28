@extends('layouts.app')

@section('title', 'Trailmark Wildlife Control')
@section('meta_description', 'Humane wildlife exclusion and attic cleanup for Northern Colorado homes — inspection, one-way doors, sealing, and sanitation tracked from first call to final invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Trailmark<br>Wildlife Control</h1>
        <p>Humane wildlife exclusion and attic cleanup for Northern Colorado homes — inspection, one-way doors, sealing, and sanitation tracked from first call to final invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View wildlife services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Trailmark handles wildlife inspections, humane exclusion, attic cleanup, animal-proofing, emergency board-up, and follow-up monitoring across Northern Colorado.</p>
        <div class="grid-3">
            @foreach([
                ['wildlife-inspection','Wildlife Inspection','Entry-point survey with a written exclusion plan.','https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80'],
                ['humane-exclusion','Humane Exclusion','One-way doors matched to species behavior.','https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80'],
                ['attic-cleanup','Attic Cleanup','Sanitation and insulation decisions after wildlife.','https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why homeowners call Trailmark</h2>
        <p class="lede">Front Range crews who fix entry points, not just relocate animals — so the same raccoon does not return next week.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Exclusion-first</h3>
                <p>One-way doors and structural sealing beat temporary traps that leave holes open.</p>
            </div>
            <div class="panel">
                <h3>Attic sanitation</h3>
                <p>Droppings, insulation, and odor cleanup documented for insurers and buyers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Inspections, materials, and follow-ups live on one ops record for dispatch and clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Trailmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open jobs</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Seal kits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
