<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use OpenTelemetry\SDK\Trace\TracerProvider;
use OpenTelemetry\SDK\Trace\SpanProcessor\SimpleSpanProcessor;
use OpenTelemetry\Contrib\Otlp\SpanExporter\OtlpHttpExporter;
use OpenTelemetry\Contrib\Otlp\SpanExporter\OtlpGrpcExporter;

class TelemetryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $protocol = env('OTEL_EXPORTER_PROTOCOL', 'http');
        $endpoint = env('OTEL_EXPORTER_OTLP_ENDPOINT', 'http://localhost:4318');

        // Pilih exporter
        $exporter = $protocol === 'grpc'
            ? new OtlpGrpcExporter(endpoint: $endpoint)
            : new OtlpHttpExporter(endpoint: $endpoint);

        $tracerProvider = new TracerProvider(
            new SimpleSpanProcessor($exporter)
        );

        // Daftarkan tracer global
        $this->app->instance(TracerProvider::class, $tracerProvider);
    }

    public function boot()
    {
        //
    }
}
