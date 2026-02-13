<?php

    namespace Database\Factories;

    use App\Models\User;
    use Illuminate\Database\Eloquent\Factories\Factory;
    use Illuminate\Support\Str;

    /**
     * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Spatie\Activitylog\Models\Activity>
     */
    class ActivityLogFactory extends Factory
    {
        protected $model = \Spatie\Activitylog\Models\Activity::class;

        public function definition(): array
        {
            $causer = User::factory()->create(); // أو User::inRandomOrder()->first()

            $subjectType = $this->faker->randomElement([
                'App\\Models\\Group',
                'App\\Models\\Student',
                'App\\Models\\Schedule',
                'App\\Models\\Attendance',
                'App\\Models\\Grade',
                'App\\Models\\Payment',
                'App\\Models\\Subscription',
            ]);

            $subjectId = rand(1, 100);

            return [
                'log_name'     => $this->faker->randomElement(['default', 'admin', 'assistant', 'system']),
                'description'  => $this->faker->randomElement([
                    'created', 'updated', 'deleted', 'graded', 'attended', 'paid', 'subscribed'
                ]),
                'subject_type' => $subjectType,
                'subject_id'   => $subjectId,
                'causer_type'  => User::class,
                'causer_id'    => $causer->id,
                'properties'   => json_encode([
                    'attributes' => ['name' => $this->faker->word()],
                    'old'        => ['name' => $this->faker->word()],
                ]),
                'batch_uuid'   => Str::uuid()->toString(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ];
        }

        public function updated()
        {
            return $this->state(function (array $attributes) {
                return [
                    'description' => 'updated',
                    'properties'  => json_encode([
                        'attributes' => ['name' => 'New Name'],
                        'old'        => ['name' => 'Old Name'],
                    ]),
                ];
            });
        }

        public function created()
        {
            return $this->state(fn() => ['description' => 'created']);
        }

        public function deleted()
        {
            return $this->state(fn() => ['description' => 'deleted']);
        }
    }
