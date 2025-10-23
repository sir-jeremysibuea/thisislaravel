@extends('layouts.app')

@section('title', 'Contact - Jujutsu Kaisen Characters')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="section-title display-4 fw-bold text-white">CONTACT <span class="text-danger">US</span></h1>
            
            <div class="card card-character">
                <div class="card-body p-5">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-white">First Name</label>
                                <input type="text" class="form-control bg-dark text-white border-danger" placeholder="Yuji">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white">Last Name</label>
                                <input type="text" class="form-control bg-dark text-white border-danger" placeholder="Itadori">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label text-white">Email</label>
                                <input type="email" class="form-control bg-dark text-white border-danger" placeholder="sorcerer@jujutsu.high">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label text-white">Subject</label>
                                <select class="form-select bg-dark text-white border-danger">
                                    <option>Character Information</option>
                                    <option>Website Feedback</option>
                                    <option>Partnership</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label text-white">Message</label>
                                <textarea class="form-control bg-dark text-white border-danger" rows="5" placeholder="Tell us about your inquiry..."></textarea>
                            </div>

                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-blood btn-lg px-5">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="row mt-5 text-center">
                <div class="col-md-4">
                    <div class="card card-character">
                        <div class="card-body">
                            <div class="text-danger display-6 mb-3">📧</div>
                            <h5 class="text-danger">Email</h5>
                            <p class="text-muted">info@nexusflow-jjk.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-character">
                        <div class="card-body">
                            <div class="text-danger display-6 mb-3">🌐</div>
                            <h5 class="text-danger">Website</h5>
                            <p class="text-muted">www.nexusflow-jjk.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-character">
                        <div class="card-body">
                            <div class="text-danger display-6 mb-3">📍</div>
                            <h5 class="text-danger">Location</h5>
                            <p class="text-muted">Tokyo Jujutsu High</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection