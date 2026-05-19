<?php

defined('MOODLE_INTERNAL') || die();

class block_flexlearn_dashboard extends block_base {

    public function init() {
        $this->title = get_string('pluginname', 'block_flexlearn_dashboard');
    }

    public function applicable_formats() {
        return [
            'all' => true,
            'course-view' => true,
            'my' => true
        ];
    }

    public function has_config() {
        return false;
    }

    public function get_content() {
        global $USER, $CFG, $COURSE;

        require_once($CFG->libdir . '/completionlib.php');

        if ($this->content !== null) {
            return $this->content;
        }

        $this->page->requires->css('/blocks/flexlearn_dashboard/styles.css');

        $fullname = fullname($USER);
        $courseid = $COURSE->id ?? SITEID;

        $courseurl = new moodle_url('/course/view.php', ['id' => $courseid]);
        $quizurl = new moodle_url('/mod/quiz/index.php', ['id' => $courseid]);
        $choiceurl = new moodle_url('/mod/choice/index.php', ['id' => $courseid]);

        $progress = 0;
        $totalactivities = 0;
        $completedactivities = 0;
        $quizcount = 0;

        if ($courseid != SITEID) {
            $completion = new completion_info($COURSE);
            $modinfo = get_fast_modinfo($COURSE);

            foreach ($modinfo->cms as $cm) {
                if ($cm->uservisible && $cm->completion != COMPLETION_TRACKING_NONE) {
                    $totalactivities++;

                    $data = $completion->get_data($cm, false, $USER->id);

                    if (
                        $data->completionstate == COMPLETION_COMPLETE ||
                        $data->completionstate == COMPLETION_COMPLETE_PASS
                    ) {
                        $completedactivities++;
                    }
                }
            }

            if ($totalactivities > 0) {
                $progress = round(($completedactivities / $totalactivities) * 100);
            }

            $quizcount = count(get_all_instances_in_course('quiz', $COURSE));
        }

        $circleoffset = 377 - (377 * $progress / 100);

        $html = '
<div class="fld-shell">

    <section class="fld-hero">

        <div class="fld-hero-left">
            <div class="fld-badge">✨ FLEXIBLE LEARNING EXPERIENCE</div>

            <h2>Halo, '.$fullname.' 👋</h2>

            <p>
                Pilih gaya belajar yang paling nyaman untukmu. Akses materi sesuai learning path,
                kerjakan EBL Quiz, dan pantau progres belajarmu secara real-time.
            </p>

            <div class="fld-actions">
                <a class="fld-btn fld-btn-primary" href="'.$courseurl.'">🚀 Mulai Belajar</a>
                <a class="fld-btn fld-btn-soft" href="'.$quizurl.'">🧠 EBL Quiz</a>
            </div>
        </div>

        <div class="fld-hero-right">
            <div class="fld-illustration">
                <div class="fld-avatar">🎓</div>
                <div class="fld-float fld-float-one">🎥 Visual</div>
                <div class="fld-float fld-float-two">📚 Reading</div>
                <div class="fld-float fld-float-three">🎧 Audio</div>
            </div>
        </div>

    </section>

    <section class="fld-style-section">

        <div class="fld-section-title">
            <span>🧭 Learning Path</span>
            <h3>Pilih gaya belajar</h3>
            <p>Setiap gaya belajar memiliki materi dan aktivitas yang berbeda.</p>
        </div>

        <div class="fld-card-grid">

            <a href="'.$choiceurl.'" class="fld-path-card fld-visual">
                <div class="fld-path-icon">🎥</div>
                <div class="fld-path-content">
                    <h4>Visual Learner</h4>
                    <p>Belajar lewat video, diagram, infografis, dan animasi konsep.</p>
                </div>
                <div class="fld-chip">Video & Visual</div>
            </a>

            <a href="'.$choiceurl.'" class="fld-path-card fld-reading">
                <div class="fld-path-icon">📚</div>
                <div class="fld-path-content">
                    <h4>Reading Learner</h4>
                    <p>Belajar lewat modul, rangkuman, artikel, dan catatan penting.</p>
                </div>
                <div class="fld-chip">Modul & Teks</div>
            </a>

            <a href="'.$choiceurl.'" class="fld-path-card fld-audio">
                <div class="fld-path-icon">🎧</div>
                <div class="fld-path-content">
                    <h4>Audio Learner</h4>
                    <p>Belajar lewat podcast, voice note, audio summary, dan listening session.</p>
                </div>
                <div class="fld-chip">Podcast & Voice</div>
            </a>

        </div>

    </section>

    <section class="fld-stats">

        <div class="fld-stat-card fld-stat-blue">
            <div class="fld-stat-icon">📘</div>
            <div>
                <strong>'.$completedactivities.'</strong>
                <span>Aktivitas selesai</span>
            </div>
        </div>

        <div class="fld-stat-card fld-stat-green">
            <div class="fld-stat-icon">✅</div>
            <div>
                <strong>'.$totalactivities.'</strong>
                <span>Total aktivitas</span>
            </div>
        </div>

        <div class="fld-stat-card fld-stat-orange">
            <div class="fld-stat-icon">🧠</div>
            <div>
                <strong>'.$quizcount.'</strong>
                <span>Quiz tersedia</span>
            </div>
        </div>

        <div class="fld-progress-card">
            <svg class="fld-ring" viewBox="0 0 140 140">
                <circle class="fld-ring-bg" cx="70" cy="70" r="60"></circle>
                <circle class="fld-ring-value" cx="70" cy="70" r="60" style="stroke-dashoffset: '.$circleoffset.';"></circle>
            </svg>
            <div class="fld-ring-text">
                <strong>'.$progress.'%</strong>
                <span>Progress</span>
            </div>
        </div>

    </section>

    <section class="fld-quiz">

        <div>
            <div class="fld-quiz-badge">⚡ EBL CHALLENGE</div>
            <h3>Uji pemahamanmu sekarang</h3>
            <p>
                Kerjakan quiz berbasis EBL dan lihat pembahasan setelah submit
                untuk memahami konsep secara lebih mendalam.
            </p>

            <a href="'.$quizurl.'" class="fld-quiz-btn">🚀 Mulai Quiz</a>
        </div>

        <div class="fld-trophy">🏆</div>

    </section>

</div>';

        $this->content = new stdClass();
        $this->content->text = $html;
        $this->content->footer = '';

        return $this->content;
    }
}