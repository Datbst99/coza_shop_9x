@extends('layouts.client')
@section('content-client')
<div class="clearfix"></div>
<div class="hom-slider">
    <div id="sequence">
        <div class="sequence-prev"><i class="fa fa-angle-left"></i></div>
        <div class="sequence-next"><i class="fa fa-angle-right"></i></div>
        <ul class="sequence-canvas">
            <li class="animate-in" style="background-image: url('{{ asset('asset/client/images/banner-04.jpg') }}');">
                <div class="sequence-caption formLeft delay400">
                    <h1>Coza shop</h1>
                    <p>
                        Chào mừng bạn đến với <strong>Coza Shop</strong> – điểm đến lý tưởng cho những tín đồ yêu thời trang.
                        Chúng tôi mang đến cho bạn những bộ sưu tập mới nhất, phong cách đa dạng từ năng động, trẻ trung
                        đến thanh lịch, sang trọng. Mỗi sản phẩm đều được lựa chọn kỹ lưỡng, đảm bảo chất lượng và bắt kịp
                        xu hướng thời trang hiện đại. Hãy cùng khám phá và tìm cho mình những item yêu thích ngay hôm nay!
                    </p>
                </div>
            </li>
            <li style="background-image: url('{{ asset('asset/client/images/banner-05.jpg') }}');">
                <div class="sequence-caption formLeft delay400">
                    <h1>Coza Shop</h1>
                    <p>
                        Phong cách của bạn chính là nguồn cảm hứng và niềm đam mê bất tận của <strong>Coza Shop</strong>.
                        Chúng tôi luôn nỗ lực mang đến những xu hướng thời trang mới nhất, chất lượng tốt nhất,
                        giúp bạn tự tin thể hiện cá tính và gu thẩm mỹ riêng. Hãy để mỗi ngày của bạn trở nên
                        đặc biệt hơn với những thiết kế tinh tế từ Coza Shop.
                    </p>
                </div>
            </li>
        </ul>
    </div>
</div>
<div class="clearfix"></div>
<div class="container_fullwidth">
    <div class="container">
        <div class="hot-products">
            <h3 class="title">Sản Phẩm Bán Chạy</h3>
            <div class="control"></div>
            <ul>
                <li>
                <div class="row">
                    @foreach ($bellingProducts as $bellingProduct)
                    <div class="col-md-3 col-sm-6">
                        <div class="products">
                            <div class="offer">Bán Chạy</div>
                            <div class="thumbnail">
                                <a href="{{ route('user.products_detail', $bellingProduct->id) }}"><img src="{{ asset("asset/client/images/products/small/$bellingProduct->img") }}" alt="Product Name"></a>
                            </div>
                            <div class="productname" style="height: 42px;">{{ $bellingProduct->name }}</div>
                            <h4 class="price">{{ format_number_to_money($bellingProduct->price_sell) }} VNĐ</h4>
                            <div class="productname" style="padding-bottom: 10px; padding-top: unset;">
                                <x-avg-stars :number="$bellingProduct->avg_rating" />
                                <span style="font-size: 14px;">Đã bán: {{ $bellingProduct->sum }}</span>
                            </div>
                            <div class="button_group"><a href="{{ route('user.products_detail', $bellingProduct->id) }}" class="button add-cart" type="button">Xem Chi Tiết</a></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                </li>
            </ul>
        </div>
        <div class="clearfix"></div>
        <div class="featured-products">
            <h3 class="title">Sản Phẩm Mới Nhất</h3>
            <div class="control"></div>
            <ul>
                <li>
                <div class="row">
                    @foreach ($newProducts as $newProduct)
                        <div class="col-md-3 col-sm-6">
                            <div class="products">
                                <div class="offer">Mới Nhất</div>
                                <div class="thumbnail"><a href="{{ route('user.products_detail', $newProduct->id) }}"><img src="{{ asset("asset/client/images/products/small/$newProduct->img") }}" alt="Product Name"></a></div>
                                <div class="productname" style="height: 42px;">{{ $newProduct->name }}</div>
                                <h4 class="price">{{ format_number_to_money($newProduct->price_sell) }} VNĐ</h4>
                                <div class="productname" style="padding-bottom: 10px; padding-top: unset;">
                                    <x-avg-stars :number="$newProduct->avg_rating" />
                                    <span style="font-size: 14px;">Đã bán: {{ $newProduct->sum }}</span>
                                </div>
                                <div class="button_group"><a href="{{ route('user.products_detail', $newProduct->id) }}" class="button add-cart" type="button">Xem Chi Tiết</a></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                </li>
            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</div>
@endsection
@section('scripts')
    <script>

        jQuery(function ($) {
            var options = {
                autoPlay: true,
                autoPlayDelay: 4000,
                cycle: true,
                nextButton: ".sequence-next",
                prevButton: ".sequence-prev",
                animateCanvas: true,

            };
            var sequenceElement = $("#sequence").sequence(options).data("sequence");
        });

    </script>

@endsection
