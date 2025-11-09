<?php

        namespace App\Http\Controllers\Admin;

        use App\Http\Controllers\Controller;
        use App\Models\User;
        use Illuminate\Http\Request;
        use Illuminate\Validation\Rule;
        use Illuminate\Support\Facades\Hash;

        class UserController extends Controller
        {
            /**
             * GET /admin/users
             * Liệt kê người dùng + tìm kiếm theo tên/email + phân trang
             */
            public function index(Request $request)
            {
                $q   = trim((string) $request->query('q', ''));
                $per = (int) $request->query('per', 20);
                $per = in_array($per, [10, 20, 25, 50, 100], true) ? $per : 20;

                $users = User::query()
                    ->when($q !== '', function ($qr) use ($q) {
                        $qr->where(function ($w) use ($q) {
                            $w->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                        });
                    })
                    ->latest('id')
                    // ✅ PHẢI paginate() TRƯỚC, withQueryString() SAU
                    ->paginate($per)
                    ->appends(request()->query());

                return view('admin.users.index', compact('users', 'q', 'per'));
            }

            /**
             * PATCH /admin/users/{user}
             * Cập nhật thông tin người dùng:
             * - name, email (unique)
             * - is_admin (bool), active (bool)
             * - password (tùy chọn, nếu nhập thì phải xác nhận)
             */
            public function update(Request $request, User $user)
            {
                $data = $request->validate([
                    'name'     => ['required', 'string', 'max:255'],
                    'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                    'is_admin' => ['nullable', 'boolean'],
                    'active'   => ['nullable', 'boolean'],

                    // Nếu có đổi mật khẩu
                    'password' => ['nullable', 'string', 'min:8', 'confirmed'],
                ], [], [
                    'name'     => 'Tên',
                    'email'    => 'Email',
                    'is_admin' => 'Quyền quản trị',
                    'active'   => 'Trạng thái',
                    'password' => 'Mật khẩu',
                ]);

                // Chuẩn hoá checkbox
                $data['is_admin'] = (int) $request->boolean('is_admin');
                $data['active']   = (int) $request->boolean('active');

                // Chỉ set password nếu người dùng nhập
                if (!empty($data['password'])) {
                    $data['password'] = Hash::make($data['password']);
                } else {
                    unset($data['password']);
                }

                $user->update($data);

                return back()->with('success', 'Cập nhật người dùng thành công.');
            }

            /**
             * DELETE /admin/users/{user}
             * Xoá người dùng. Chặn tự xoá chính mình.
             */
            public function destroy(User $user)
            {
                if (auth()->id() === $user->id) {
                    return back()->with('error', 'Bạn không thể tự xoá tài khoản của chính mình.');
                }

                $user->delete();

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Đã xoá người dùng.');
            }
        }


