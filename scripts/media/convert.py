#!/usr/bin/env python3

import sys
import json
import base64
import subprocess
import os
import warnings
warnings.filterwarnings("ignore")

def convert_with_ffmpeg(input_path: str, output_path: str, resolution: str = None) -> dict:
    cmd = ["ffmpeg", "-y", "-i", input_path]

    if resolution and resolution != "original":
        w, h = resolution.split("x")
        cmd += ["-vf", f"scale={w}:{h}"]

    cmd.append(output_path)

    result = subprocess.run(cmd, capture_output=True)

    if result.returncode != 0:
        return {"error": result.stderr.decode()}

    return {"path": output_path}

def convert_document(input_path: str, output_path: str, from_fmt: str, to_fmt: str) -> dict:
    try:
        if from_fmt == "txt" and to_fmt == "pdf":
            from reportlab.pdfgen import canvas as rl_canvas
            c = rl_canvas.Canvas(output_path)
            with open(input_path, "r") as f:
                lines = f.readlines()
            y = 750
            for line in lines:
                if y < 50:
                    c.showPage()
                    y = 750
                c.drawString(50, y, line.strip())
                y -= 15
            c.save()
            return {"path": output_path}

        elif from_fmt == "docx" and to_fmt == "txt":
            from docx import Document
            doc   = Document(input_path)
            text  = "\n".join(p.text for p in doc.paragraphs)
            with open(output_path, "w") as f:
                f.write(text)
            return {"path": output_path}

        else:
            return {"error": f"Document conversion {from_fmt} -> {to_fmt} not yet supported."}

    except Exception as e:
        return {"error": str(e)}

def main():
    args        = json.loads(base64.b64decode(sys.argv[1]))
    input_path  = args.get("input_path", "")
    output_path = args.get("output_path", "")
    from_format = args.get("from_format", "")
    to_format   = args.get("to_format", "")
    resolution  = args.get("resolution")
    media_type  = args.get("type", "auto")

    os.makedirs(os.path.dirname(output_path), exist_ok=True)

    video_formats = {"mp4", "webm", "avi", "mkv", "mov", "gif"}
    audio_formats = {"mp3", "wav", "ogg", "flac", "aac"}
    image_formats = {"png", "jpg", "jpeg", "webp", "bmp"}

    if from_format in video_formats or to_format in video_formats or media_type == "video":
        result = convert_with_ffmpeg(input_path, output_path, resolution)
    elif from_format in audio_formats or to_format in audio_formats:
        result = convert_with_ffmpeg(input_path, output_path)
    elif from_format in image_formats or to_format in image_formats:
        from PIL import Image
        img = Image.open(input_path).convert("RGB")
        img.save(output_path)
        result = {"path": output_path}
    else:
        result = convert_document(input_path, output_path, from_format, to_format)

    print(json.dumps(result))

if __name__ == "__main__":
    main()
