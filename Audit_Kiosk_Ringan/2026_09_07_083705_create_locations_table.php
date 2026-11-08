    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        public function up(): void
        {
            if (!Schema::hasTable('locations')) {
                Schema::create('locations', function (Blueprint $table) {
                    $table->id();

                    // Nama lokasi
                    $table->string('name');

                    // Alamat lengkap
                    $table->text('address')->nullable();

                    // Titik GPS
                    $table->decimal('latitude', 10, 7);
                    $table->decimal('longitude', 10, 7);

                    // Radius geofence dalam meter
                    $table->unsignedInteger('radius')->default(100);

                    // Status lokasi
                    $table->enum('status', [
                        'active',
                        'inactive',
                    ])->default('active');

                    // Keterangan tambahan
                    $table->text('description')->nullable();

                    $table->timestamps();

                    // Index
                    $table->index('status');
                });
            }
        }

        public function down(): void
        {
            Schema::dropIfExists('locations');
        }
    };
