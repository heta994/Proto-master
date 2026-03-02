<?php
/**
 * Single Project Page - TinkerProto
 * Enhanced detailed project view with perfect layout
 */

require_once 'includes/db.php';

// Get project ID
if (!isset($_GET['id'])) {
    redirect('projects.php');
}

$id = (int)$_GET['id'];

// Get project data
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    redirect('projects.php');
}


$page_title = $project['title'];
?>
<?php include 'includes/header.php'; ?>

<style>
/* Enhanced Project Page Styles */
.project-hero {
    background: linear-gradient(135deg, #0072ff 0%, #0056cc 100%);
    padding: 2rem 0;
}

.project-image-container {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    margin-bottom: 2rem;
}

.project-image-container img {
    width: 100%;
    height: auto;
    display: block;
}

.project-level-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.95rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
}

.section-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 3px solid #0072ff;
}

.section-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #0072ff, #0056cc);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
}

.section-icon i {
    font-size: 1.5rem;
    color: white;
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: #212529;
}

.component-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1rem;
}

.component-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    transition: all 0.3s ease;
    border-left: 4px solid #0072ff;
}

.component-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.component-item i {
    font-size: 1.5rem;
    color: #0072ff;
    margin-right: 1rem;
}

.step-item {
    display: flex;
    margin-bottom: 1.5rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.step-item:hover {
    background: #e9ecef;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.step-number {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #0072ff, #0056cc);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.25rem;
    margin-right: 1.5rem;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(0, 114, 255, 0.3);
}

.step-content {
    flex: 1;
}

.step-content p {
    margin: 0;
    color: #495057;
    line-height: 1.8;
}

.sidebar-sticky {
    position: sticky;
    top: 100px;
}

.resource-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 1rem;
    margin-bottom: 0.75rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.resource-btn i {
    margin-right: 0.75rem;
    font-size: 1.25rem;
}

.resource-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
}

.share-buttons {
    display: flex;
    gap: 0.5rem;
}

.share-btn {
    flex: 1;
    padding: 0.75rem;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 1.25rem;
}

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

.help-card {
    background: linear-gradient(135deg, #0072ff 0%, #ffffff 100%);
    color: white;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    border: 1px solid #e3f2fd;
}

.help-card h6 {
    color: #0072ff;
    font-weight: 700;
    margin-bottom: 1rem;
}

.help-card .btn {
    background: white;
    color: #0072ff;
    border: 2px solid #0072ff;
    font-weight: 600;
}

.help-card .btn:hover {
    background: #0072ff;
    color: white;
}

.video-container {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.project-meta {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 12px;
    margin-bottom: 2rem;
}

.meta-item {
    display: flex;
    align-items: center;
}

.meta-item i {
    font-size: 1.5rem;
    color: #0072ff;
    margin-right: 0.75rem;
}

.meta-item-content strong {
    display: block;
    color: #212529;
    font-weight: 700;
}

.meta-item-content span {
    color: #6c757d;
    font-size: 0.9rem;
}

.alert-kit {
    background: linear-gradient(135deg, #ffcc00 0%, #ff9900 100%);
    border: none;
    color: #212529;
    border-radius: 12px;
    padding: 1.25rem;
    font-weight: 600;
}

.alert-kit a {
    color: #212529;
    text-decoration: underline;
    font-weight: 700;
}

@media print {
    .sidebar-sticky, .share-buttons, .help-card { display: none; }
}

/* Code Section Styles */
.code-container {
    position: relative;
}

.code-block {
    background: #2d3748;
    color: #e2e8f0;
    border-radius: 12px;
    padding: 1.5rem;
    margin: 0;
    overflow-x: auto;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    line-height: 1.6;
    border: 1px solid #4a5568;
}

.code-block code {
    background: transparent;
    color: inherit;
    padding: 0;
    border-radius: 0;
}

.code-block::-webkit-scrollbar {
    height: 8px;
}

.code-block::-webkit-scrollbar-track {
    background: #1a202c;
    border-radius: 4px;
}

.code-block::-webkit-scrollbar-thumb {
    background: #4a5568;
    border-radius: 4px;
}

.code-block::-webkit-scrollbar-thumb:hover {
    background: #718096;
}

/* Syntax highlighting for C++ */
.code-block .language-cpp {
    color: #e2e8f0;
}

.code-block .comment {
    color: #68d391;
    font-style: italic;
}

.code-block .keyword {
    color: #63b3ed;
    font-weight: bold;
}

.code-block .string {
    color: #fbb6ce;
}

.code-block .number {
    color: #f6ad55;
}

/* Copy button styles */
.btn-copy {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 0.5rem;
    border-radius: 6px;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

.btn-copy:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}
</style>

<!-- Project Hero Section -->
<section class="project-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3" style="background: transparent; padding: 0;">
                <li class="breadcrumb-item"><a href="index.php" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="projects.php" class="text-white">Projects</a></li>
                <li class="breadcrumb-item active text-white-50"><?php echo clean($project['title']); ?></li>
            </ol>
        </nav>
        
        <h1 class="display-5 fw-bold text-white mb-0"><?php echo clean($project['title']); ?></h1>
    </div>
</section>

<!-- Project Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                
                <!-- Project Meta Info -->
                <div class="project-meta">
                    <div class="meta-item">
                        <i class="bi bi-award-fill"></i>
                        <div class="meta-item-content">
                            <strong><?php echo $project['level']; ?></strong>
                            <span>Difficulty Level</span>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="bi bi-calendar-check"></i>
                        <div class="meta-item-content">
                            <strong><?php echo date('M d, Y', strtotime($project['created_at'])); ?></strong>
                            <span>Published</span>
                        </div>
                    </div>
                    <?php if ($project['components']): 
                    $component_count = count(array_map('trim', explode(',', $project['components'])));
                    ?>
                    <div class="meta-item">
                        <i class="bi bi-gear-fill"></i>
                        <div class="meta-item-content">
                            <strong><?php echo $component_count; ?> Components</strong>
                            <span>Required</span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Project Image -->
                <?php if ($project['image'] && file_exists('uploads/images/' . $project['image'])): ?>
                <div class="project-image-container">
                    <img src="uploads/images/<?php echo $project['image']; ?>" 
                         alt="<?php echo clean($project['title']); ?>">
                    <span class="project-level-badge badge-<?php echo strtolower($project['level']); ?>">
                        <?php echo $project['level']; ?>
                    </span>
                </div>
                <?php endif; ?>
                
                <!-- Description -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <h2 class="section-title">About This Project</h2>
                    </div>
                    <p class="lead mb-0" style="line-height: 1.8; color: #495057;">
                        <?php echo clean($project['description']); ?>
                    </p>
                </div>
                
                <!-- Required Components -->
                <?php if ($project['components']): ?>
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-gear-fill"></i>
                        </div>
                        <h2 class="section-title">Required Components</h2>
                    </div>
                    <div class="component-list">
                        <?php 
                        $components = array_map('trim', explode(',', $project['components']));
                        foreach ($components as $component): 
                        ?>
                        <div class="component-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span><?php echo clean($component); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="alert alert-kit mt-4 mb-0">
                        <i class="bi bi-box-seam-fill me-2"></i>
                        <strong>Good News!</strong> All these components are included in the 
                        <a href="components.php">TinkerProto Starter Kit</a>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Build Steps -->
                <?php if ($project['steps']): ?>
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-list-ol"></i>
                        </div>
                        <h2 class="section-title">Step-by-Step Instructions</h2>
                    </div>
                    <div class="steps-container">
                        <?php
                        // Parse steps - assuming they're separated by <br> or in HTML format
                        $steps_html = $project['steps'];
                        
                        // Clean the entire HTML content first
                        $steps_html = preg_replace('/[©ÅÔâú]/u', '', $steps_html);
                        
                        // Try multiple step formats
                        $steps_found = false;
                        
                        // Format 1: Emoji-numbered steps (1️⃣, 2️⃣, etc.)
                        if (preg_match_all('/([1-9]️⃣[^<]*(?:<br>|$))/u', $steps_html, $matches)) {
                            $step_num = 1;
                            foreach ($matches[1] as $step) {
                                $step_text = strip_tags($step);
                                $step_text = preg_replace('/^[1-9]️⃣\s*/u', '', $step_text);
                                $step_text = preg_replace('/[©ÅÔâú╬®]/u', '', $step_text);
                                $step_text = trim($step_text);
                                if (!empty($step_text)) {
                                    echo '<div class="step-item">';
                                    echo '<div class="step-number">' . $step_num . '</div>';
                                    echo '<div class="step-content"><p>' . clean($step_text) . '</p></div>';
                                    echo '</div>';
                                    $step_num++;
                                }
                            }
                            $steps_found = true;
                        }
                        // Format 2: Numbered steps with backtick (1´, 2´, etc.)
                        elseif (preg_match_all('/([1-9][´`]\s*[^<]*(?:<br>|$))/u', $steps_html, $matches)) {
                            $step_num = 1;
                            foreach ($matches[1] as $step) {
                                $step_text = strip_tags($step);
                                $step_text = preg_replace('/^[1-9][´`]\s*/u', '', $step_text);
                                $step_text = preg_replace('/[©ÅÔâú╬®]/u', '', $step_text);
                                $step_text = trim($step_text);
                                if (!empty($step_text)) {
                                    echo '<div class="step-item">';
                                    echo '<div class="step-number">' . $step_num . '</div>';
                                    echo '<div class="step-content"><p>' . clean($step_text) . '</p></div>';
                                    echo '</div>';
                                    $step_num++;
                                }
                            }
                            $steps_found = true;
                        }
                        // Format 3: Simple numbered lines (1., 2., etc.)
                        elseif (preg_match_all('/([1-9]\.\s*[^<]*(?:<br>|$))/u', $steps_html, $matches)) {
                            $step_num = 1;
                            foreach ($matches[1] as $step) {
                                $step_text = strip_tags($step);
                                $step_text = preg_replace('/^[1-9]\.\s*/u', '', $step_text);
                                $step_text = preg_replace('/[©ÅÔâú╬®]/u', '', $step_text);
                                $step_text = trim($step_text);
                                if (!empty($step_text)) {
                                    echo '<div class="step-item">';
                                    echo '<div class="step-number">' . $step_num . '</div>';
                                    echo '<div class="step-content"><p>' . clean($step_text) . '</p></div>';
                                    echo '</div>';
                                    $step_num++;
                                }
                            }
                            $steps_found = true;
                        }
                        // Format 4: Line break separated steps
                        elseif (strpos($steps_html, '<br>') !== false || strpos($steps_html, '<br/>') !== false) {
                            $lines = preg_split('/<br\s*\/?>/i', $steps_html);
                            $step_num = 1;
                            foreach ($lines as $line) {
                                $step_text = strip_tags($line);
                                $step_text = preg_replace('/[©ÅÔâú╬®]/u', '', $step_text);
                                $step_text = trim($step_text);
                                if (!empty($step_text) && strlen($step_text) > 10) { // Only show substantial steps
                                    echo '<div class="step-item">';
                                    echo '<div class="step-number">' . $step_num . '</div>';
                                    echo '<div class="step-content"><p>' . clean($step_text) . '</p></div>';
                                    echo '</div>';
                                    $step_num++;
                                }
                            }
                            $steps_found = true;
                        }
                        
                        // If no structured steps found, fallback to HTML display
                        if (!$steps_found) {
                            $clean_steps = preg_replace('/[©ÅÔâú╬®]/u', '', $steps_html);
                            echo '<div class="step-content">' . $clean_steps . '</div>';
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Arduino Code Section -->
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <h2 class="section-title">Arduino Code</h2>
                    </div>
                    <div class="code-container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0">Copy this code to your Arduino IDE:</h6>
                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCode()">
                                <i class="bi bi-clipboard me-1"></i>Copy Code
                            </button>
                        </div>
                        <pre id="arduinoCode" class="code-block"><code class="language-cpp">/*
 * <?php echo clean($project['title']); ?>
 * TinkerProto Project
 */

// Pin definitions
const int TRIG_PIN = 9;      // Ultrasonic sensor trigger pin
const int ECHO_PIN = 10;     // Ultrasonic sensor echo pin
const int LED_PIN = 13;      // LED pin
const int BUZZER_PIN = 8;    // Buzzer pin

// Variables
long duration;
int distance;

void setup() {
  // Initialize serial communication
  Serial.begin(9600);
  
  // Set pin modes
  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);
  pinMode(LED_PIN, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  
  Serial.println("<?php echo clean($project['title']); ?> - Starting...");
}

void loop() {
  // Clear the trigger pin
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  
  // Send 10us pulse to trigger pin
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);
  
  // Read echo pin and calculate distance
  duration = pulseIn(ECHO_PIN, HIGH);
  distance = duration * 0.034 / 2;
  
  // Display distance on serial monitor
  Serial.print("Distance: ");
  Serial.print(distance);
  Serial.println(" cm");
  
  // Control LED and buzzer based on distance
  if (distance < 20) {
    digitalWrite(LED_PIN, HIGH);
    tone(BUZZER_PIN, 1000);
    Serial.println("Object detected!");
  } else {
    digitalWrite(LED_PIN, LOW);
    noTone(BUZZER_PIN);
  }
  
  delay(500); // Wait 500ms before next reading
}</code></pre>
                        
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-lightbulb me-2"></i>
                            <strong>Pro Tip:</strong> Make sure to install the Arduino IDE and select the correct board (Arduino Uno) before uploading this code.
                        </div>
                    </div>
                </div>
                
                <!-- YouTube Video -->
                <?php if ($project['youtube_link']): ?>
                <div class="section-card">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="bi bi-play-circle-fill"></i>
                        </div>
                        <h2 class="section-title">Video Tutorial</h2>
                    </div>
                    <?php
                    // Extract video ID from YouTube URL
                    $video_id = '';
                    if (preg_match('/[?&]v=([^&]+)/', $project['youtube_link'], $matches)) {
                        $video_id = $matches[1];
                    } elseif (preg_match('/youtu\.be\/([^?]+)/', $project['youtube_link'], $matches)) {
                        $video_id = $matches[1];
                    }
                    ?>
                    <?php if ($video_id): ?>
                    <div class="video-container">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/<?php echo $video_id; ?>" 
                                    allowfullscreen
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="<?php echo clean($project['youtube_link']); ?>" 
                       class="btn btn-danger btn-lg" target="_blank">
                        <i class="bi bi-youtube me-2"></i>Watch Video Tutorial
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar-sticky">
                    
                    <!-- Resources Card -->
                    <div class="section-card">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-download text-primary me-2"></i>Resources
                        </h5>
                        
                        <?php if ($project['pdf_link']): ?>
                        <a href="uploads/pdfs/<?php echo clean($project['pdf_link']); ?>" 
                           class="resource-btn btn btn-outline-danger" download>
                            <i class="bi bi-file-pdf-fill"></i>
                            Download PDF Guide
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($project['youtube_link']): ?>
                        <a href="<?php echo clean($project['youtube_link']); ?>" 
                           class="resource-btn btn btn-outline-danger" target="_blank">
                            <i class="bi bi-youtube"></i>
                            Watch on YouTube
                        </a>
                        <?php endif; ?>
                        
                        <a href="components.php" class="resource-btn btn btn-accent">
                            <i class="bi bi-cart-check-fill"></i>
                            Buy Component Kit
                        </a>
                        
                        <button onclick="window.print()" class="resource-btn btn btn-outline-secondary">
                            <i class="bi bi-printer-fill"></i>
                            Print Instructions
                        </button>
                    </div>
                    
                    <!-- Share Card -->
                    <div class="section-card">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-share text-primary me-2"></i>Share Project
                        </h5>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               class="share-btn btn btn-primary" target="_blank" title="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($project['title']); ?>" 
                               class="share-btn btn btn-info" target="_blank" title="Share on Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=<?php echo urlencode($project['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               class="share-btn btn btn-success" target="_blank" title="Share on WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
        
        
    </div>
</section>

<script>
// Copy code to clipboard function
function copyCode() {
    const codeElement = document.getElementById('arduinoCode');
    const codeText = codeElement.textContent || codeElement.innerText;
    
    // Create a temporary textarea element
    const tempTextarea = document.createElement('textarea');
    tempTextarea.value = codeText;
    document.body.appendChild(tempTextarea);
    
    // Select and copy the text
    tempTextarea.select();
    tempTextarea.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        document.execCommand('copy');
        
        // Show success feedback
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check me-1"></i>Copied!';
        button.classList.add('btn-success');
        button.classList.remove('btn-outline-secondary');
        
        // Reset button after 2 seconds
        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-secondary');
        }, 2000);
        
    } catch (err) {
        console.error('Failed to copy code: ', err);
        alert('Failed to copy code. Please select and copy manually.');
    }
    
    // Remove the temporary element
    document.body.removeChild(tempTextarea);
}

// Syntax highlighting for Arduino code
document.addEventListener('DOMContentLoaded', function() {
    const codeBlock = document.getElementById('arduinoCode');
    if (codeBlock) {
        let code = codeBlock.innerHTML;
        
        // Basic syntax highlighting
        code = code.replace(/(\/\*[\s\S]*?\*\/|\/\/.*$)/gm, '<span class="comment">$1</span>');
        code = code.replace(/\b(const|int|long|void|if|else|for|while|do|break|continue|return|switch|case|default|true|false|null|HIGH|LOW|INPUT|OUTPUT)\b/g, '<span class="keyword">$1</span>');
        code = code.replace(/"([^"]*)"/g, '<span class="string">"$1"</span>');
        code = code.replace(/\b(\d+)\b/g, '<span class="number">$1</span>');
        
        codeBlock.innerHTML = code;
    }
});
</script>


<?php include 'includes/footer.php'; ?>
