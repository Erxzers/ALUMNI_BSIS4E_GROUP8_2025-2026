<?php
function analyze_job_alignment_ai($course, $jobTitle) {
    $apiKey = ""; // Put your OpenAI API key here

    $course = trim((string)$course);
    $jobTitle = trim((string)$jobTitle);

    if ($course === '' || $jobTitle === '') {
        return [
            'alignment' => '',
            'reason' => 'Course or job title is missing.'
        ];
    }

    $prompt = "
You are an evaluator for an alumni tracer study.

Decide if the job title is related to the graduate's course.

Course: {$course}
Job Title: {$jobTitle}

Rules:
- Aligned = clearly related to the course
- Partially Aligned = somewhat related or uses transferable skills
- Not Aligned = not related to the course

Return ONLY valid JSON:
{
  \"alignment\": \"Aligned\",
  \"reason\": \"Short explanation here\"
}
";

    $payload = [
    "model" => "gpt-4o-mini",
    "input" => $prompt,
    "max_output_tokens" => 150
];

    $ch = curl_init("https://api.openai.com/v1/responses");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer " . $apiKey
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $response = curl_exec($ch);
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($httpCode !== 200) {
    curl_close($ch);
    return [
        'alignment' => '',
        'reason' => 'HTTP Error: ' . $httpCode . ' Response: ' . $response
    ];
}

    if (curl_errno($ch)) {
        curl_close($ch);
        return [
            'alignment' => '',
            'reason' => 'AI request failed.'
        ];
    }

    curl_close($ch);

    $result = json_decode($response, true);

$text = '';

if (!empty($result['output_text'])) {
    $text = $result['output_text'];
} elseif (isset($result['output']) && is_array($result['output'])) {
    foreach ($result['output'] as $outputItem) {
        if (!empty($outputItem['content']) && is_array($outputItem['content'])) {
            foreach ($outputItem['content'] as $contentItem) {
                if (isset($contentItem['text'])) {
                    $text .= $contentItem['text'];
                }
            }
        }
    }
}

$text = trim($text);

/* remove markdown fences if present */
$text = preg_replace('/^```json\s*/i', '', $text);
$text = preg_replace('/^```\s*/', '', $text);
$text = preg_replace('/\s*```$/', '', $text);
$text = trim($text);

/* try direct JSON decode first */
$json = json_decode($text, true);

/* if direct decode fails, try extracting the first JSON object */
if (!$json) {
    if (preg_match('/\{.*\}/s', $text, $matches)) {
        $json = json_decode($matches[0], true);
    }
}

if (!$json || !isset($json['alignment'])) {
    return [
        'alignment' => '',
        'reason' => 'AI response could not be read properly.'
    ];
}

$alignment = trim((string)$json['alignment']);

if (!in_array($alignment, ['Aligned', 'Partially Aligned', 'Not Aligned'], true)) {
    return [
        'alignment' => '',
        'reason' => 'Invalid AI alignment result.'
    ];
}

return [
    'alignment' => $alignment,
    'reason' => trim((string)($json['reason'] ?? 'AI analyzed the course and job title.'))
];
}
?>