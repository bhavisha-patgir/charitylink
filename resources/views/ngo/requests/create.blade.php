@extends('layouts.ngo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">Request Resources</h3>
            <p class="text-muted small">Post your organization's needs to connect with donors and volunteers.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4 bg-primary text-white p-5 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <i class="fas fa-hand-holding-heart fs-1 opacity-50"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Operational Tip</h4>
                    <p class="small opacity-75">Be specific about the quantity and description. High priority requests are highlighted to potential donors for faster response.</p>
                    <div class="mt-4 pt-4 border-top border-white opacity-25">
                        <small>CharityLink NGO Portal v2.0</small>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card-body p-5">
                        <form action="{{ route('ngo.requests.store_standalone') }}" method="POST">
                            @csrf
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Request Title</label>
                                    <input type="text" name="title" class="form-control bg-light border-0 py-3" placeholder="e.g., 50 Food Packets Needed for Shelter" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Resource Category</label>
                                    <select name="category" class="form-select bg-light border-0 py-3" required>
                                        <option value="" selected disabled>Select Category</option>
                                        <option value="food">Food</option>
                                        <option value="clothes">Clothes</option>
                                        <option value="medicine">Medicine</option>
                                        <option value="books">Books</option>
                                        <option value="others">Others</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Quantity Needed</label>
                                    <input type="number" name="quantity_needed" class="form-control bg-light border-0 py-3" min="1" placeholder="Units" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Priority Level</label>
                                    <div class="d-flex gap-3 mt-2">
                                        <input type="radio" class="btn-check" name="priority" id="p-low" value="low">
                                        <label class="btn btn-outline-info rounded-pill px-4" for="p-low">Low</label>

                                        <input type="radio" class="btn-check" name="priority" id="p-med" value="medium" checked>
                                        <label class="btn btn-outline-warning rounded-pill px-4" for="p-med">Medium</label>

                                        <input type="radio" class="btn-check" name="priority" id="p-high" value="high">
                                        <label class="btn btn-outline-danger rounded-pill px-4" for="p-high">High</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Description / Purpose</label>
                                    <textarea name="description" class="form-control bg-light border-0 py-3" rows="4" placeholder="Explain why these resources are needed..." required></textarea>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Delivery Address</label>
                                    <input type="text" name="delivery_address" class="form-control bg-light border-0 py-3" placeholder="Exact drop-off location" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted text-uppercase">City</label>
                                    <input type="text" name="city" class="form-control bg-light border-0 py-3" placeholder="City" required>
                                </div>
                                <div class="col-12 pt-4">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold w-100 shadow-sm">
                                        Post Resource Request <i class="fas fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
