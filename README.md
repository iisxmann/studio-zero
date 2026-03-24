# Studio Zero

> An all-in-one AI-powered CLI toolkit for generating websites, music, audiobooks, and more — entirely offline using local machine learning models.

---

## Features

### Available Now

| Module | Description |
|--------|-------------|
| **Website Builder** | Generate complete static websites from CLI prompts. AI writes content, generates images, and composes background music. Choose from 4 themes: Minimal, Modern, Dark, Classic. |
| **Music Generator** | Describe a mood or style and generate original music using MusicGen. Output as `.wav`. |
| **Audiobook Generator** | Convert text or text files into spoken audio using Piper TTS. |
| **Bug Finder** | Analyze source code files for bugs, issues, and improvement suggestions using Qwen2.5. |
| **File Converter** | Convert between document formats (PDF, DOCX, TXT, HTML) and media formats (images, audio). |
| **Video Converter** | Re-encode and resize video files using ffmpeg. |

### Planned

- [ ] Image editing and upscaling
- [ ] Batch document processing
- [ ] Multi-language TTS voices
- [ ] Code generation assistant
- [ ] Dataset builder for ML training
- [ ] Podcast generator

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| CLI Interface | PHP 8.1+ |
| AI / ML Backend | Python 3 + PyTorch (CPU) |
| Text Generation | [Flan-T5-base](https://huggingface.co/google/flan-t5-base) |
| Image Generation | [aMUSEd-256](https://huggingface.co/amused/amused-256) |
| Music Generation | [MusicGen-small](https://huggingface.co/facebook/musicgen-small) |
| Text-to-Speech | [Piper](https://github.com/rhasspy/piper) — en_US Lessac Medium |
| Code Analysis | [Qwen2.5-0.5B-Instruct](https://huggingface.co/Qwen/Qwen2.5-0.5B-Instruct) |
| Image Classification | [EfficientNet-B0](https://huggingface.co/google/efficientnet-b0) |
| Visual QA | [BLIP-vqa-base](https://huggingface.co/Salesforce/blip-vqa-base) |
| Media Conversion | ffmpeg |
| Dependency Management | Composer (PHP) |

All models run **100% locally** — no API keys, no internet connection required at runtime.

---

## Requirements

- Docker (recommended)
- Or: PHP 8.1+, Python 3.10+, ffmpeg, Composer

---

## Quick Start (Docker)

```bash
git clone https://github.com/iisxmann/studio-zero.git
cd studio-zero
docker build -t studio-zero .
docker run -it studio-zero
```

The Docker build downloads all AI models during the image build process. Once built, the container runs fully offline.

---

## Quick Start (Local)

```bash
git clone https://github.com/iisxmann/studio-zero.git
cd studio-zero

# Install PHP dependencies
composer install

# Install Python dependencies
pip install -r requirements.txt

# Run
php bin/app.php
```

---

## Usage

Studio Zero runs as an interactive CLI. When launched, you'll see the main menu:

```
╔══════════════════╗
║  Main Menu       ║
╚══════════════════╝

  1) Website Builder
  2) Music Generator
  3) Audiobook Generator
  4) Bug Finder
  5) File Converter
  6) Video Converter
  7) Exit
```

### Website Builder Example

```
? Enter your site name: My Portfolio
? Brief description: A creative developer portfolio
? Select site type: Portfolio
? Select pages: Home, About, Gallery, Contact
? Select a template: dark
? Add background music? Yes
? Describe the music mood: cinematic ambient
```

Output is saved to `output/websites/my-portfolio/`.

---

## Project Structure

```
studio-zero/
├── bin/                    # Entry point
├── src/
│   ├── CLI/                # Terminal UI components
│   ├── AI/                 # PHP→Python bridge and engine wrappers
│   ├── Modules/            # Feature modules
│   │   ├── WebsiteBuilder/
│   │   ├── MusicGenerator/
│   │   ├── AudiobookGenerator/
│   │   ├── BugFinder/
│   │   ├── FileConverter/
│   │   └── VideoConverter/
│   └── Util/               # Shared utilities
├── scripts/                # Python AI scripts
│   ├── text/
│   ├── image/
│   ├── audio/
│   ├── code/
│   └── media/
├── templates/              # HTML templates and partials
├── output/                 # Generated files (gitignored)
├── config/                 # Application configuration
└── tests/                  # Unit and integration tests
```

---

## Running Tests

```bash
composer test
```

---

## License

MIT
