@extends('layouts.app')

@section('content')
<div class="row">

    <!-- 左：カテゴリ -->
    <div class="col-3">
        @foreach ($categories as $category)
            <div>
                <a href="{{ route('products.index', ['category_id' => $category->id]) }}">
                    {{ $category->name }}
                </a>
            </div>
        @endforeach
    </div>

    <!-- 右：商品 -->
    <div class="col-9">
        <div class="container">
            <h1>商品一覧 {{ $total_count }}件</h1>
        </div>

        <!-- 🔽 画像と同じリンク型ソート -->
        <div>
            Sort By
            <a href="{{ route('products.index', ['sort' => 'id'] + request()->only('category_id')) }}">ID</a>
            <a href="{{ route('products.index', ['sort' => 'price_asc'] + request()->only('category_id')) }}">Price</a>
            <a href="{{ route('products.index', ['sort' => 'created_at_desc'] + request()->only('category_id')) }}">
                Created At
            </a>
        </div>

        <div class="container mt-4">
            <div class="row w-100">
                @foreach($products as $product)
                <div class="col-3">
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ asset('img/dummy.png') }}" class="img-thumbnail">
                    </a>
                    <div>
                        {{ $product->name }}<br>
                        ￥{{ $product->price }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ページネーション -->
        {{ $products->appends(request()->query())->links() }}
    </div>

</div>
@endsection