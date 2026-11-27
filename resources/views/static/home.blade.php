@extends('layouts.main')

@section('title', 'Главная — Парфюмерная студия')

@section('content')

    <!-- 1. Слайдер про конструктор -->
    <div class="custom-slider">
        <div class="slide slide-1 active">
            <span class="slide-badge">Уникальный конструктор</span>
            <h1>Сделай свой идеальный аромат</h1>
            <p>Создай парфюм с нуля или измени ноты в любимом флаконе под свой характер.</p>
            <a href="#constructor" class="btn btn-light">Перейти в конструктор</a>
        </div>

        <div class="slide slide-2">
            <span class="slide-badge">Полная свобода выбора</span>
            <h2>Устала от лишней ноты в аромате?</h2>
            <p>Хочешь чего-то новенького? Бесит «табак» рядом с ванилью? Убери лишнее и замени на любимый аккорд!</p>
            <a href="#constructor" class="btn btn-light">Изменить формулу</a>
        </div>

        <div class="slide slide-3">
            <span class="slide-badge">Твоя парфюмерная лаборатория</span>
            <h2>Твой уникальный аромат в твоих руках</h2>
            <p>Выбирай ноты по настроению и регулируй их насыщенность. Разделяй и властвуй.</p>
            <a href="#constructor" class="btn btn-light">Собрать свой флакон</a>
        </div>

        <button class="slider-btn prev-btn" onclick="changeSlide(-1)">&#10094;</button>
        <button class="slider-btn next-btn" onclick="changeSlide(1)">&#10095;</button>
    </div>

    <!-- 2. Фильтры и поиск -->
    <div class="filter-box">
        <h3 class="filter-title">Подбор аромата</h3>
        <form action="{{ route('home') }}" method="GET">
            <div class="filter-grid">
                <input type="text" name="search" class="form-control" placeholder="Название или бренд..." value="{{ request('search') }}">

                <select name="category_id" class="form-control">
                    <option value="">Все категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="aroma_type_id" class="form-control">
                    <option value="">Любой аромат</option>
                    @foreach($aromaTypes as $type)
                        <option value="{{ $type->id }}" {{ request('aroma_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>

                <select name="intensity_id" class="form-control">
                    <option value="">Насыщенность</option>
                    @foreach($intensities as $intensity)
                        <option value="{{ $intensity->id }}" {{ request('intensity_id') == $intensity->id ? 'selected' : '' }}>
                            {{ $intensity->name }}
                        </option>
                    @endforeach
                </select>

                <select name="gender_id" class="form-control">
                    <option value="">Для кого</option>
                    @foreach($genders as $gender)
                        <option value="{{ $gender->id }}" {{ request('gender_id') == $gender->id ? 'selected' : '' }}>
                            {{ $gender->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" class="form-control">
                    <option value="">Сортировка: новинки</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Алфавит (А — Я)</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Алфавит (Я — А)</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена: дешевле</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена: дороже</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-indigo">Применить фильтры</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Сбросить</a>
            </div>
        </form>
    </div>

    <!-- 3. Каталог товаров -->
    <h2 class="section-title">Каталог парфюмерии ({{ $products->count() }})</h2>

    @if($products->isEmpty())
        <div class="empty-box">
            <h3>Ароматы по вашему запросу не найдены</h3>
            <p>Попробуйте сбросить фильтры или добавьте товары в базу данных.</p>
        </div>
    @else
        <div class="products-grid">
            @foreach($products as $product)
                @php
                    $activeDiscount = $product->discounts
                        ->where('start_date', '<=', now()->toDateString())
                        ->where('end_date', '>=', now()->toDateString())
                        ->first();
                    $finalPrice = $activeDiscount 
                        ? $product->price * (1 - $activeDiscount->percent / 100) 
                        : $product->price;
                @endphp

                <div class="product-card">
                    <div class="card-img-wrap">
                        <img src="{{ $product->image ?: 'https://placehold.co' . urlencode($product->name) }}" alt="{{ $product->name }}">

                        @if($activeDiscount)
                            <span class="badge-discount">-{{ $activeDiscount->percent }}%</span>
                        @endif

                        @if($product->stock <= 0 && $product->is_preorder)
                            <span class="badge-preorder">Предзаказ</span>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="card-meta">{{ $product->manufacturer }} • {{ $product->gender->name }}</div>
                        <h3 class="card-title">{{ $product->name }}</h3>

                        <div class="tags">
                            <span class="tag">{{ $product->category->name }}</span>
                            @if($product->aromaType)
                                <span class="tag">{{ $product->aromaType->name }}</span>
                            @endif
                            @if($product->intensity)
                                <span class="tag">{{ $product->intensity->name }}</span>
                            @endif
                        </div>

                        <p class="card-desc">{{ Str::limit($product->description, 70) }}</p>

                        <div class="price-box">
                            @if($activeDiscount)
                                <span class="old-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                                <span class="discount-price">{{ number_format($finalPrice, 0, ',', ' ') }} ₽</span>
                            @else
                                <span class="current-price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                            @endif
                        </div>

                        <div class="card-actions">
                            <a href="#" class="btn btn-purple">Подробнее</a>
                            <button type="button" class="btn btn-secondary" title="В избранное">♡</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
