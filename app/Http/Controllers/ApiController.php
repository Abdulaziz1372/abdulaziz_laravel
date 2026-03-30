<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        // Assuming field names based on common UCAS logic (usually username/password)
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->post('https://quiztoxml.ucas.edu.ps/api/login', [
            'username' => $request->Username ?? $request->username ?? $request->student_id,
            'password' => $request->Password ?? $request->password,
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['Token'])) {
            // Save or update student data
            Student::updateOrCreate(
                ['student_id' => $data['data']['user_id']],
                [
                    'name' => $data['data']['user_ar_name'],
                    'token' => $data['Token'],
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'student_id' => $data['data']['user_id'],
                    'token' => $data['Token']
                ]
            ]);
        }

        // Must return this exact message on failure
        return response()->json([
            'success' => false,
            'message' => 'كلمة المرور او اسم المستخدم خطا'
        ], 401);
    }

    public function getSchedule(Request $request)
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->post('https://quiztoxml.ucas.edu.ps/api/get-table', [
            'user_id' => $request->user_id,
            'token' => $request->token,
        ]);

        $scheduleData = $response->json();

        if ($response->successful() && isset($scheduleData['data'])) {
            // Clear old schedule for this student
            Schedule::where('student_id', $request->user_id)->delete();

            foreach ($scheduleData['data'] as $item) {
                // Determine day and time
                $day = '';
                $time = '';
                $days = ['S' => 'Saturday', 'N' => 'Sunday', 'M' => 'Monday', 'T' => 'Tuesday', 'W' => 'Wednesday', 'R' => 'Thursday'];
                
                foreach ($days as $key => $name) {
                    if (!empty($item[$key])) {
                        $day = $name;
                        $time = $item[$key];
                        break;
                    }
                }

                Schedule::create([
                    'student_id' => $request->user_id,
                    'course_code' => $item['subject_no'] ?? null,
                    'course_name' => $item['subject_name'] ?? null,
                    'lecturer' => $item['teacher_name'] ?? null,
                    'day' => $day,
                    'time' => $time,
                    'hall' => $item['room_no'] ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Schedule updated successfully',
                'data' => $scheduleData['data']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch schedule'
        ], 400);
    }

    public function webLogin(Request $request)
    {
        $loginResponse = $this->login($request);
        $data = json_decode($loginResponse->getContent(), true);

        if (isset($data['success']) && $data['success']) {
            session([
                'student_id' => $data['data']['student_id'],
                'name' => Student::where('student_id', $data['data']['student_id'])->first()->name,
                'token' => $data['data']['token']
            ]);

            $this->getSchedule(new Request([
                'user_id' => $data['data']['student_id'],
                'token' => $data['data']['token']
            ]));

            return redirect()->route('dashboard');
        }

        return redirect()->back()->with('error', 'كلمة المرور او اسم المستخدم خطا');
    }

    public function dashboard()
    {
        if (!session('student_id')) {
            return redirect()->route('login');
        }

        $schedules = Schedule::where('student_id', session('student_id'))->get();
        return view('dashboard', compact('schedules'));
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
