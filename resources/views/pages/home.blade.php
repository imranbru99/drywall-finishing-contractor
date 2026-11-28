@extends('layouts.app')

@section('title', 'Levelcraft Drywall')
@section('meta_description', 'Hang, tape, and Level 5 finish for Columbus remodels — flat walls under critical light, with mud days and sanding windows tracked before painters arrive.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Levelcraft<br>Drywall</h1>
        <p>Hang, tape, and Level 5 finish for Columbus remodels — flat walls under critical light, with mud days and sanding windows tracked before painters arrive.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a drywall quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View finishing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Levelcraft handles drywall hanging, taping and finishing, Level 5 skim coats, texture matching, water-damage board replacement, and punch repairs across central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['tape-and-finish','Tape & Finish','Level 4 finishes ready for flat paint.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['level-5-skim','Level 5 Skim','Critical-light skim coats for gloss.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['drywall-hang','Drywall Hang','Board hanging with clean cutouts.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why GCs book Levelcraft</h2>
        <p class="lede">Finishers who chase light, not just schedule — so paint day does not reveal every joint.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Light-ready finishes</h3>
                <p>Level 4/5 scopes matched to gloss paint and grazing light.</p>
            </div>
            <div class="panel">
                <h3>Punch-friendly crews</h3>
                <p>Repairs and texture matches that do not leave islands of sheen.</p>
            </div>
            <div class="panel">
                <h3>ERP-run mud days</h3>
                <p>Hang, tape, and sand windows live on one job record for GCs and owners.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Levelcraft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Open rooms</div>
                    <div class="metric"><strong>$134k</strong> Pipeline</div>
                    <div class="metric"><strong>72</strong> Sheet packs</div>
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
