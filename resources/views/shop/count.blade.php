{{--
    One box of the home page: a number, what it counts, and the way to the page behind it.
    مربع واحد في الصفحة الرئيسية: عدد، وما يعدّه، ورابط صفحته
--}}
<div class="col-lg-3 col-xs-6">
    <div class="small-box bg-{{ $color }}">
        <div class="inner">
            <h3>{{ number_format($number) }}</h3>
            <p>{{ $label }}</p>
        </div>
        <div class="icon">
            <i class="fa fa-{{ $icon }}"></i>
        </div>
        <a href="{{ $link }}" class="small-box-footer">Open <i class="fa fa-arrow-circle-right"></i></a>
    </div>
</div>
