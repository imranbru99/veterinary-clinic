@extends('layouts.app')

@section('title', 'Pawbridge Veterinary')
@section('meta_description', 'Wellness exams, dentistry, and soft-tissue surgery for Austin dogs and cats — a clinic that tracks vaccines, inventory, and discharge notes without the chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pawbridge<br>Veterinary</h1>
        <p>Wellness exams, dentistry, and soft-tissue surgery for Austin dogs and cats — a clinic that tracks vaccines, inventory, and discharge notes without the chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a pet visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pawbridge delivers wellness exams, vaccinations, dentistry, soft-tissue surgery, diagnostics, and chronic-care follow-ups for dogs and cats across greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['wellness-exam','Wellness Exam','Vaccines and weight trends.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['dental-cleaning','Dental Cleaning','Charted anesthesia dentistry.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['soft-tissue-surgery','Soft-Tissue Surgery','Scheduled surgery days.','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin trusts Pawbridge</h2>
        <p class="lede">A neighborhood vet clinic that treats medical records and pharmacy stock as seriously as the exam.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Full exam documentation</h3>
                <p>Vaccines, weights, and differentials land on the patient chart before checkout.</p>
            </div>
            <div class="panel">
                <h3>Pharmacy that matches the plan</h3>
                <p>Inventory decrements when meds leave the counter.</p>
            </div>
            <div class="panel">
                <h3>Surgery days scheduled cleanly</h3>
                <p>Pre-op, procedure, and recovery blocks stay visible to the whole team.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pawbridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>62</strong> Today patients</div>
                    <div class="metric"><strong>$48k</strong> Week revenue</div>
                    <div class="metric"><strong>210</strong> SKU on hand</div>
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
