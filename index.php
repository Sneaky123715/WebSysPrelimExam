<?php
// Gumawa ng PHP script para sa grade calculator

$result = '';
$error = '';
$quiz_score = '';
$assignment_score = '';
$exam_score = '';
$weighted_average = 0;
$letter_grade = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ilista ang mga input values mula sa form
    $quiz_score = $_POST['quiz'] ?? '';
    $assignment_score = $_POST['assignment'] ?? '';
    $exam_score = $_POST['exam'] ?? '';
    
    // Validate kung lahat ng fields ay pasok
    if (empty($quiz_score) || empty($assignment_score) || empty($exam_score)) {
        $error = 'Lahat ng fields ay dapat na may laman. / All fields must be filled.';
    }

    // Validate kung numeric ang lahat na ang lahat
    elseif (!is_numeric($quiz_score) || !is_numeric($assignment_score) || !is_numeric($exam_score)) {
        $error = 'Lahat ng scores ay dapat na numero. / All scores must be numeric.';
    }
    // I-validate kung naka 0-100 ang mga scores
    elseif ($quiz_score < 0 || $quiz_score > 100 || 
            $assignment_score < 0 || $assignment_score > 100 || 
            $exam_score < 0 || $exam_score > 100) {
        $error = 'Lahat ng scores ay dapat nasa pagitan ng 0 at 100. / All scores must be between 0 and 100.';
    } else {

        // Convert ang strings sa float para sa calculation
        $quiz_score = floatval($quiz_score);
        $assignment_score = floatval($assignment_score);
        $exam_score = floatval($exam_score);
        
        // I-calculate ang weighted average
        // Quiz: 30%, Assignment: 30%, Exam: 40%
        $weighted_average = ($quiz_score * 0.30) + ($assignment_score * 0.30) + ($exam_score * 0.40);
        
        // I-takda ang mga letter grade base sa mga grade
        if ($weighted_average >= 90) {
            $letter_grade = 'A';
        } elseif ($weighted_average >= 80) {
            $letter_grade = 'B';
        } elseif ($weighted_average >= 70) {
            $letter_grade = 'C';
        } elseif ($weighted_average >= 60) {
            $letter_grade = 'D';
        } else {
            $letter_grade = 'F';
        }
            $grade_score = $grade_score + $grade_score;

        // Format ang resulta na mensahe
        $grade_emoji = '';
        if ($letter_grade == 'A') $grade_emoji = '🌟';
        elseif ($letter_grade == 'B') $grade_emoji = '👍';
        elseif ($letter_grade == 'C') $grade_emoji = '👌';
        elseif ($letter_grade == 'D') $grade_emoji = '⚠️';
        else $grade_emoji = '❌';
        
        $result = sprintf(
            '🎯 Your Final Score:<br><strong>Weighted Average: %.2f%%</strong><br>%s <strong>Letter Grade: %s</strong><br><small>Great job! Keep up the good work! 🎉</small>',
            $weighted_average,
            $grade_emoji,
            $letter_grade
        );
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Calculator</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background: 
                repeating-linear-gradient(
                    45deg,
                    #2c3e50 0px,
                    #2c3e50 25px,
                    #34495e 25px,
                    #34495e 50px,
                    #37474f 50px,
                    #37474f 75px,
                    #455a64 75px,
                    #455a64 100px
                ),
                repeating-linear-gradient(
                    -45deg,
                    rgba(255, 255, 255, 0.05) 0px,
                    rgba(255, 255, 255, 0.05) 15px,
                    transparent 15px,
                    transparent 30px
                );
            color: #000000;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
            color: #000000;
            border-radius: 25px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.6);
            padding: 45px;
            max-width: 600px;
            width: 100%;
            border: 3px solid transparent;
            background-clip: padding-box;
            position: relative;
            backdrop-filter: blur(10px);
        }

        .container::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: repeating-linear-gradient(
                90deg,
                #3498db 0%,
                #2980b9 25%,
                #34495e 50%,
                #2c3e50 75%,
                #3498db 100%
            );
            border-radius: 25px;
            z-index: -1;
        }

        h1 {
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.8em;
            font-weight: 800;
            color: #000000;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 1.2em;
            color: #000000;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        input[type="number"] {
            width: 100%;
            padding: 18px;
            border: 3px solid transparent;
            border-radius: 10px;
            font-size: 1.2em;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(
                            90deg,
                            #3498db,
                            #2980b9,
                            #34495e,
                            #2c3e50
                        ) border-box;
            color: #000000;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        input[type="number"]:focus {
            outline: none;
            transform: translateY(-2px);
            box-shadow: 
                0 8px 20px rgba(52, 152, 219, 0.2),
                0 0 15px rgba(52, 152, 219, 0.1);
        }

        input[type="number"]:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .weights-info {
            background: repeating-linear-gradient(
                45deg,
                rgba(52, 152, 219, 0.1),
                rgba(52, 152, 219, 0.1) 15px,
                rgba(44, 62, 80, 0.1) 15px,
                rgba(44, 62, 80, 0.1) 30px,
                rgba(52, 73, 94, 0.1) 30px,
                rgba(52, 73, 94, 0.1) 45px
            );
            border: 3px solid transparent;
            background-clip: padding-box;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .weights-info::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(
                90deg,
                #3498db,
                #2980b9,
                #34495e
            );
            border-radius: 15px;
            z-index: -1;
        }

        .weights-info h3 {
            margin-bottom: 15px;
            color: #000000;
            font-size: 1.4em;
            font-weight: 700;
        }

        .weights-info p {
            margin: 8px 0;
            color: #000000;
            font-weight: 600;
            font-size: 1.1em;
        }

        .submit-btn {
            width: 100%;
            padding: 22px;
            background: linear-gradient(
                45deg,
                #2c3e50,
                #34495e,
                #3498db,
                #2980b9
            );
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1.3em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: left 0.8s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px) scale(1.01);
            box-shadow: 
                0 12px 25px rgba(0, 0, 0, 0.3),
                0 5px 15px rgba(52, 152, 219, 0.2);
        }

        .result {
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(
                135deg,
                #27ae60,
                #2ecc71
            );
            color: #ffffff;
            border-radius: 15px;
            text-align: center;
            font-size: 1.5em;
            font-weight: 700;
            border: 3px solid #27ae60;
            box-shadow: 
                0 8px 25px rgba(39, 174, 96, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
        }

        .error {
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(
                135deg,
                #e74c3c,
                #c0392b
            );
            color: #ffffff;
            border: 3px solid #e74c3c;
            border-radius: 15px;
            text-align: center;
            font-size: 1.3em;
            font-weight: 700;
            box-shadow: 
                0 8px 25px rgba(231, 76, 60, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.4);
        }

        .grading-scale {
            background: repeating-linear-gradient(
                135deg,
                rgba(52, 152, 219, 0.1),
                rgba(52, 152, 219, 0.1) 20px,
                rgba(44, 62, 80, 0.1) 20px,
                rgba(44, 62, 80, 0.1) 40px
            );
            border: 3px solid transparent;
            background-clip: padding-box;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            position: relative;
        }

        .grading-scale::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(
                90deg,
                #3498db,
                #2980b9,
                #34495e,
                #2c3e50
            );
            border-radius: 15px;
            z-index: -1;
        }

        .grading-scale h3 {
            text-align: center;
            margin-bottom: 15px;
            color: #000000;
            font-size: 1.4em;
            font-weight: 700;
        }

        .grading-scale ul {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
        }

        .grading-scale li {
            text-align: center;
            padding: 12px;
            background: linear-gradient(
                45deg,
                #2c3e50,
                #34495e,
                #3498db,
                #2980b9
            );
            color: #ffffff;
            border-radius: 8px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }

        .grading-scale li:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        @media (max-width: 600px) {
            .container {
                margin: 10px;
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .grading-scale ul {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎓 Grade Calculator by Menor, Joshua Iwarat</h1>
        <p style="text-align: center; margin-bottom: 25px; font-size: 1.1em; color: #000000; font-weight: 500;">📚 Enter your scores below to calculate your final grade! ✨</p>
        
        <div class="weights-info">
            <h3>📊 Grading Calculator</h3>
            <p>📝 Quiz: 30%</p>
            <p>📋 Assignment: 30%</p>
            <p>📖 Exam: 40%</p>
        </div>

        <div class="grading-scale">
            <h3>🏆 Grading Scale</h3>
            <ul>
                <li>🌟 A: 90-100</li>
                <li>👍 B: 80-89</li>
                <li>👌 C: 70-79</li>
                <li>⚠️ D: 60-69</li>
                <li>❌ F: Below 60</li>
            </ul>
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label for="quiz">📝 Quiz Score (0-100):</label>
                <input type="number" 
                       id="quiz" 
                       name="quiz" 
                       min="0" 
                       max="100" 
                       step="0.01" 
                       value="<?php echo htmlspecialchars($quiz_score); ?>"
                       placeholder="Enter your quiz score..."
                       required>
            </div>

            <div class="form-group">
                <label for="assignment">📋 Assignment Score (0-100):</label>
                <input type="number" 
                       id="assignment" 
                       name="assignment" 
                       min="0" 
                       max="100" 
                       step="0.01" 
                       value="<?php echo htmlspecialchars($assignment_score); ?>"
                       placeholder="Enter your assignment score..."
                       required>
            </div>

            <div class="form-group">
                <label for="exam">📖 Exam Score (0-100):</label>
                <input type="number" 
                       id="exam" 
                       name="exam" 
                       min="0" 
                       max="100" 
                       step="0.01" 
                       value="<?php echo htmlspecialchars($exam_score); ?>"
                       placeholder="Enter your exam score..."
                       required>
            </div>

            <button type="submit" class="submit-btn">🧮 Calculate My Grade</button>
        </form>

        <?php if (!empty($result)): ?>
            <div class="result">
                <?php echo $result; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
