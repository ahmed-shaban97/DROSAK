<?php
namespace Database\Factories;

use App\Models\Content;
use App\Enums\ContentTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentFactory extends Factory
{
protected $model = Content::class;

public function definition(): array
{
$types = [ContentTypeEnum::Assignment, ContentTypeEnum::Exam, ContentTypeEnum::Lesson];

$type = $this->faker->randomElement($types);

return [
'title' => $this->faker->sentence(3),
'type' => $type,
'group_id' => null, // هيتحدد في Seeder
'uploaded_by' => null, // هيتحدد في Seeder
'file_path' => 'https://drive.google.com/file/d/' . $this->faker->regexify('[A-Za-z0-9_-]{25,35}') . '/view',
'deadline' => in_array($type, [ContentTypeEnum::Assignment, ContentTypeEnum::Exam])
? $this->faker->dateTimeBetween('now', '+1 month')
: null,
];
}
}
