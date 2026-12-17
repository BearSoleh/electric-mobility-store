<section id="compare" class="comparison" aria-labelledby="compare-title" tabindex="-1">
    <div class="container">
        <div class="comparison-heading">
            <div>
                <p class="comparison-label">Side-by-side</p>
                <h2 id="compare-title">Compare Specifications</h2>
            </div>
            @if($comparisonCategories->isNotEmpty())
                <div class="comparison-filters" role="group" aria-label="Filter models by category" hidden>
                    <button type="button" data-filter="" aria-pressed="true">All Models</button>
                    @foreach($comparisonCategories as $category)
                        <button type="button" data-filter="{{ $category->id }}" aria-pressed="false">{{ $category->name }}</button>
                    @endforeach
                </div>
            @endif
        </div>
        @include('components.commerce-errors')
        @if($models->isEmpty())
            <p>No models are available to compare yet.</p>
        @else
            <p class="sr-only" role="status" data-compare-status></p>
            <div class="comparison-frame">
                <table aria-labelledby="compare-title" aria-describedby="compare-note">
                    <thead>
                        <tr>
                            <th scope="col">Model</th>
                            <th scope="col">Category</th>
                            <th scope="col">Motor</th>
                            <th scope="col">Max range</th>
                            <th scope="col">Battery</th>
                            <th scope="col">Price (RM)</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($models as $model)
                            <tr data-category="{{ $model->category_id }}">
                                <th scope="row"><a href="{{ route('products.show', $model->slug) }}">{{ $model->name }}</a></th>
                                <td class="compare-category">{{ $model->category->name }}</td>
                                @foreach($model->specifications() as $label => $value)
                                    <td class="compare-measure"><span aria-hidden="true">{{ $label }}</span>{{ $value ?? '—' }}</td>
                                @endforeach
                                <td class="compare-price">{{ App\Support\Money::format($model->price) }}</td>
                                <td class="compare-action">
                                    @if($model->stock_quantity > 0)
                                        <form action="{{ route('cart.items.store', $model) }}" method="POST" data-submit-form>
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" data-submit-button aria-label="Add to Cart — {{ $model->name }}">Add to Cart</button>
                                        </form>
                                    @else
                                        <span>Out of stock</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="comparison-note" id="compare-note">Demo catalogue · Prices are in Malaysian ringgit. A dash (—) means the specification is unavailable.</p>
        @endif
    </div>
</section>
