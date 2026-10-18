@props(['categories','filters'])
<form class="catalog-toolbar shop-toolbar" method="GET" action="{{ route('shop.index') }}">
<div class="form-field"><label for="q">Search products</label><div class="input-wrap"><input id="q" name="q" value="{{ $filters['q']??'' }}" maxlength="100" placeholder="Name, brand or SKU"></div></div>
<div class="form-field"><label for="category">Category</label><select name="category" id="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category']??'')===$category->slug)>{{ $category->name }}</option>@endforeach</select></div>
<div class="form-field"><label for="sort">Sort by</label><select name="sort" id="sort">@foreach(['newest'=>'Newest','price_asc'=>'Price: low to high','price_desc'=>'Price: high to low'] as $value=>$label)<option value="{{ $value }}" @selected(($filters['sort']??'newest')===$value)>{{ $label }}</option>@endforeach</select></div>
<button class="button button-dark" type="submit">Apply</button><a class="text-link" href="{{ route('shop.index') }}">Clear filters</a>
</form>
