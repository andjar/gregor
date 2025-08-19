// This file will contain the more complex JavaScript logic for recording and playback.
// The basic data and methods are initialized inline in index.php for simplicity.

document.addEventListener('alpine:init', () => {
    Alpine.data('chantPlayer', function() { 
        // Get the base data from the inline script in index.php
        const baseData = chantPlayer();

        return {
            ...baseData,

            init() {
                this.synth = new Tone.Synth({
                    oscillator: { type: 'sine' },
                    envelope: {
                        attack: 0.005,
                        decay: 0.1,
                        sustain: 0.3,
                        release: 1
                    }
                }).toDestination();
            },

            playChant() {
                if (!this.chantScore) return;
                this.isPlaying = true;

                const notes = [];
                this.chantScore.lines.forEach(line => {
                    line.notations.forEach(notation => {
                        notation.neumes.forEach(neume => {
                            neume.notes.forEach(note => {
                                if(note.isLiquescent) return; // Skip ornamental notes for now
                                notes.push({
                                    pitch: note.pitch.toString(),
                                    duration: note.duration * 0.5 // Adjust timing as needed
                                });
                            });
                        });
                    });
                });
                
                let time = Tone.now();
                notes.forEach(note => {
                    const frequency = Tone.Frequency(note.pitch).transpose(parseInt(this.pitchShift));
                    this.synth.triggerAttackRelease(frequency, note.duration, time);
                    time += note.duration;
                });

                // Set a timeout to reset the playing state
                Tone.Transport.scheduleOnce(() => {
                    this.isPlaying = false;
                }, time - Tone.now());
            },

            stopChant() {
                this.synth.releaseAll();
                Tone.Transport.cancel(); // Clear any scheduled events
                this.isPlaying = false;
            },

            async startRecording() {
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                        this.mediaRecorder = new MediaRecorder(stream);
                        this.audioChunks = [];
                        this.mediaRecorder.ondataavailable = event => {
                            this.audioChunks.push(event.data);
                        };
                        this.mediaRecorder.onstop = () => {
                            const audioBlob = new Blob(this.audioChunks, { type: 'audio/wav' });
                            this.userRecordingUrl = URL.createObjectURL(audioBlob);
                        };
                        this.mediaRecorder.start();
                        this.isRecording = true;
                    } catch (err) {
                        console.error('Error accessing microphone:', err);
                        alert('Could not access the microphone. Please ensure you have given permission.');
                    }
                } else {
                    alert('Your browser does not support audio recording.');
                }
            },

            stopRecording() {
                if (this.mediaRecorder && this.isRecording) {
                    this.mediaRecorder.stop();
                    this.isRecording = false;
                }
            }
        }
    });
});
