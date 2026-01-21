@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="about-us container">
      <div class="mw-930">
        <h2 class="page-title">FAQ'S</h2>
      </div>
      <div class="about-us__content pb-5 mb-5">

                    
                    <!-- FAQ's Style1 -->
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-10 col-lg-10 mx-auto">
                            <div class="accordion" id="accordionFaq">
                                <h3 class="faqttl">FAQ'S</h3>
                                @foreach($faqs as $index => $faq)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading{{ $index }}">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="false" aria-controls="collapse{{ $index }}">
                                                {{ $faq->title }}
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $index }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $index }}" data-bs-parent="#accordionFaq">
                                            <div class="accordion-body">
                                                <p>{{ $faq->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                              
                             
                               
                               
                            </div>
                        </div>
                    </div>
                    <!-- End FAQ's Style1 -->
                    </div>
                                </section>
</main>
            <!--End Body Container-->
@endsection 