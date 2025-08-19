<?php
require_once 'db.php';

$result = $db->query('SELECT * FROM chants');
$chants = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $chants[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gregor</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/exsurge@1.1.0/dist/exsurge.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tone@14.7.77/build/Tone.min.js"></script>
</head>
<body x-data="chantPlayer()">
    <div class="container">
        <header>
            <h1>Gregor</h1>
            <p>Learn Gregorian Chanting</p>
        </header>

        <main>
            <div class="chant-list">
                <h2>Chants</h2>
                <ul>
                    <template x-for="chant in chants" :key="chant.id">
                        <li @click="selectChant(chant)" :class="{ 'active': selectedChant && selectedChant.id === chant.id }">
                            <span x-text="chant.title"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <div class="chant-viewer" x-show="selectedChant">
                <h3 x-text="selectedChant ? selectedChant.title : ''"></h3>
                <p x-text="selectedChant ? selectedChant.description : ''"></p>
                <div class="sheet-music" id="chant-container">
                    <!-- Exsurge will render the chant here -->
                </div>
                <div class="player">
                    <h4>Playback Controls</h4>
                    <div class="playback-controls">
                        <button @click="playChant" :disabled="isPlaying">Play</button>
                        <button @click="stopChant" :disabled="!isPlaying">Stop</button>
                    </div>
                    
                    <div class="pitch-controls">
                        <label for="pitch">Pitch Adjustment (semitones): </label>
                        <input type="range" min="-5" max="5" value="0" x-model="pitchShift">
                        <span x-text="pitchShift"></span>
                    </div>

                    <h4>Your Recording</h4>
                    <div class="recording-controls">
                        <button @click="startRecording" :disabled="isRecording">Record</button>
                        <button @click="stopRecording" :disabled="!isRecording">Stop</button>
                    </div>
                    <audio controls x-show="userRecordingUrl" :src="userRecordingUrl"></audio>
                </div>
            </div>
             <div class="placeholder" x-show="!selectedChant">
                <p>Select a chant to begin.</p>
            </div>
        </main>
    </div>

    <script src="app.js"></script>
    <script>
        function chantPlayer() {
            return {
                chants: <?php echo json_encode($chants); ?>,
                selectedChant: null,
                isRecording: false,
                isPlaying: false,
                userRecordingUrl: null,
                pitchShift: 0,
                chantContext: null,
                chantScore: null,
                synth: null,

                async selectChant(chant) {
                    this.selectedChant = chant;
                    this.userRecordingUrl = null; 
                    if (this.isPlaying) this.stopChant();

                    try {
                        const response = await fetch(chant.gabc_file);
                        const gabc = await response.text();
                        
                        document.getElementById('chant-container').innerHTML = '';

                        this.chantContext = new exsurge.ChantContext(exsurge.TextMeasuringStrategy.Canvas);
                        this.chantScore = exsurge.Gabc.load(gabc, this.chantContext);
                        
                        let layout = new exsurge.ChantLayout(this.chantScore, this.chantContext);
                        layout.layout();
                        
                        exsurge.Renderer.draw(document.getElementById('chant-container'), layout);

                    } catch(error) {
                        console.error("Error loading or rendering chant:", error);
                        document.getElementById('chant-container').innerText = 'Failed to load chant.';
                    }
                },
                
                playChant() {
                    // Implementation in app.js
                },

                stopChant() {
                    // Implementation in app.js
                },

                startRecording() {
                    // Implementation in app.js
                },
                stopRecording() {
                    // Implementation in app.js
                }
            }
        }
    </script>
</body>
</html>
