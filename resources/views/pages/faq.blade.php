@extends('layouts.app')

@section('title', 'FAQ - E-Learning')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Câu Hỏi Thường Gặp (FAQ)</h1>
            <p class="text-lg text-gray-600">Câu trả lời nhanh cho các câu hỏi phổ biến nhất</p>
        </div>

        <!-- FAQ Items -->
        <div class="space-y-6">
            <!-- Question 1 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Khóa học có hiệu lực bao lâu?</h3>
                <p class="text-gray-600">Các khóa học được mua một lần và có thể truy cập trọn đời. Bạn có thể học lại và ôn tập bất cứ lúc nào.</p>
            </div>

            <!-- Question 2 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Tôi có thể yêu cầu hoàn lại tiền không?</h3>
                <p class="text-gray-600">Có, chúng tôi cung cấp chính sách đảm bảo tiền hoàn lại trong 30 ngày nếu bạn không hài lòng với khóa học.</p>
            </div>

            <!-- Question 3 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Làm cách nào để liên hệ với giáo viên?</h3>
                <p class="text-gray-600">Mỗi khóa học có phần thảo luận nơi bạn có thể đặt câu hỏi cho giáo viên. Giáo viên sẽ đáp lại trong vòng 24 giờ.</p>
            </div>

            <!-- Question 4 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Có chứng chỉ hoàn thành không?</h3>
                <p class="text-gray-600">Có, sau khi hoàn thành khóa học, bạn sẽ nhận được chứng chỉ kỹ thuật số mà có thể chia sẻ trên mạng xã hội hoặc CV.</p>
            </div>

            <!-- Question 5 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Tôi có cần kinh nghiệm trước không?</h3>
                <p class="text-gray-600">Hầu hết các khóa học được thiết kế cho người mới bắt đầu, nhưng một số khóa nâng cao có yêu cầu kiến thức cơ bản.</p>
            </div>

            <!-- Question 6 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Các khóa học có được cập nhật không?</h3>
                <p class="text-gray-600">Các giáo viên thường xuyên cập nhật nội dung khóa học để đảm bảo thông tin luôn mới nhất và kỹ thuật phù hợp.</p>
            </div>

            <!-- Question 7 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Tôi có thể tải xuống nội dung khóa học không?</h3>
                <p class="text-gray-600">Một số bài giảng có thể tải xuống để xem ngoại tuyến, nhưng điều này tùy thuộc vào từng khóa học cụ thể.</p>
            </div>

            <!-- Question 8 -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-3">Làm cách nào để báo cáo vấn đề kỹ thuật?</h3>
                <p class="text-gray-600">Nếu bạn gặp vấn đề kỹ thuật, vui lòng liên hệ với <a href="{{ route('contact') }}" class="text-blue-600 hover:text-blue-700">đội hỗ trợ của chúng tôi</a>.</p>
            </div>
        </div>
    </div>
</div>
@endsection
