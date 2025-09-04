<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\Customer;
use OpenTelemetry\API\Globals;
use OpenTelemetry\API\Trace\StatusCode;

class CustomerAuthController extends Controller
{

    private $tracer;

    /**
     * Register Customer
     */

    public function __construct()
    {
        // Ambil tracer dengan nama service
        $this->tracer = Globals::tracerProvider()->getTracer('customer-auth-controller');
    }

    public function register(Request $request)
    {

        $span = $this->tracer->spanBuilder('Customer Register')->startSpan();
        $scope = $span->activate();

     try{
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|max:100|unique:customers',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $customer = Customer::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $token = $customer->createToken('customer-token')->plainTextToken;

        $span->setAttribute('customer.id', $customer->id);
        $span->setAttribute('customer.email', $customer->email);

        return response()->json([
            'message' => 'Register berhasil',
            'token'   => $token,
            'user'    => $customer,
        ], 201);
     } catch (\Throwable $e) {
            $span->recordException($e);
            $span->setStatus(\OpenTelemetry\API\Trace\StatusCode::STATUS_ERROR);
            Log::error("Register failed", ['error' => $e->getMessage()]);
            throw $e;
        } finally {
            $span->end();
            $scope->detach();
        }
    }

    /**
     * Login Customer
     */
    public function login(Request $request)
    {

        $span = $this->tracer->spanBuilder('Customer Login')->startSpan();
        $scope = $span->activate();


     try{
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $customer = Customer::where('email', $validated['email'])->first();

        if (!$customer || !Hash::check($validated['password'], $customer->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah'],
            ]);
        }

        // Hapus token lama (opsional, biar 1 user 1 token saja)
        $customer->tokens()->delete();

        $token = $customer->createToken('customer-token')->plainTextToken;

        $span->setAttribute('customer.id', $customer->id);
        $span->setAttribute('customer.email', $customer->email);

        Log::info("Customer login sukses", ['email' => $customer->email]);

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $customer,
        ]);
     } catch (\Throwable $e) {
            $span->recordException($e);
            $span->setStatus(\OpenTelemetry\API\Trace\StatusCode::STATUS_ERROR);
            Log::error("Login failed", ['error' => $e->getMessage()]);
            throw $e;
        } finally {
            $span->end();
            $scope->detach();
        }
    }

    /**
     * Logout Customer
     */
    public function logout(Request $request)
    {

        $span = $this->tracer->spanBuilder('Customer Logout')->startSpan();
        $scope = $span->activate();

     try {
        $user = $request->user();

        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();

            $span->setAttribute('customer.id', $user->id);
            $span->setAttribute('customer.email', $user->email);

            Log::info("Customer logout", ['email' => $user->email]);
        } else {
            $span->setStatus(\OpenTelemetry\API\Trace\StatusCode::ERROR);
            Log::warning("Logout attempted without valid token");
        }

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    } catch (\Throwable $e) {
        $span->recordException($e);
        $span->setStatus(\OpenTelemetry\API\Trace\StatusCode::ERROR);
        Log::error("Logout failed", ['error' => $e->getMessage()]);
        throw $e;
    } finally {
        $span->end();
        $scope->detach();
    }
    }

    /**
     * Profile Customer
     */
    public function profile(Request $request)
    {

        $span = $this->tracer->spanBuilder('Customer Profile')->startSpan();
        $scope = $span->activate();

     try {
        $user = $request->user();

        if ($user) {
            $span->setAttribute('customer.id', $user->id);
            $span->setAttribute('customer.email', $user->email);

            return response()->json([
                'user' => $user,
            ]);
        } else {
            $span->setStatus(\OpenTelemetry\API\Trace\StatusCode::ERROR);
            Log::warning("Profile requested without authentication");

            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }
    } finally {
        $span->end();
        $scope->detach();
    }
}
}
