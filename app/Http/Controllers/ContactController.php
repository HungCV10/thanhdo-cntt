<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest;
use Illuminate\Http\Request;

/**
 * ContactController – Xử lý trang liên hệ & form tư vấn tuyển sinh
 */
class ContactController extends Controller
{
    // Hiển thị trang liên hệ: GET /lien-he
    public function index()
    {
        return view('pages.contact.index');
    }

    // Xử lý form đăng ký tư vấn: POST /lien-he
    public function store(Request $request)
    {
        // Validate dữ liệu đầu vào (Hỗ trợ cả số di động và số điện thoại bàn doanh nghiệp Việt Nam)
        $validated = $request->validate([
            'full_name' => 'required|string|min:2|max:255',
            'phone'     => ['required', 'string', 'regex:/^(\+84|84|0)(2[0-9]{1,2}|3[2-9]|5[25689]|7[06-9]|8[1-9]|9[0-9])[0-9]{7,8}$/'],
            'email'     => 'nullable|email|max:255',
            'high_school' => 'nullable|string|max:255',
            'grade'     => 'nullable|in:10,11,12,other',
            'topic'     => 'nullable|string|max:255',
            'message'   => 'nullable|string|max:2000',
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'full_name.min'      => 'Họ và tên phải có ít nhất 2 ký tự.',
            'phone.required'     => 'Vui lòng nhập số điện thoại.',
            'phone.regex'        => 'Số điện thoại không hợp lệ (chấp nhận số di động hoặc số cố định Việt Nam).',
            'email.email'        => 'Địa chỉ email không hợp lệ.',
        ]);

        // Thêm IP để theo dõi spam
        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        // Lưu vào database
        ConsultationRequest::create($validated);

        // Redirect về trang liên hệ với thông báo thành công
        return redirect()->route('contact')
            ->with('success', 'Gửi thông tin liên hệ thành công! Văn phòng Khoa Công nghệ Thông tin – Trường Đại học Thành Đô sẽ phản hồi trong thời gian sớm nhất.');
    }
}
