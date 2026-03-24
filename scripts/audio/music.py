#!/usr/bin/env python3

import sys
import json
import base64
import warnings
warnings.filterwarnings("ignore")

def main():
    args        = json.loads(base64.b64decode(sys.argv[1]))
    prompt      = args.get("prompt", "calm ambient music")
    output_path = args.get("output_path", "/tmp/music.wav")
    duration    = int(args.get("duration", 15))

    import os
    import torch
    import scipy.io.wavfile
    from transformers import AutoProcessor, MusicgenForConditionalGeneration

    cache      = os.environ.get("HF_HUB_CACHE", "/opt/models/hub")
    model_name = "facebook/musicgen-small"

    processor = AutoProcessor.from_pretrained(model_name, cache_dir=cache)
    model     = MusicgenForConditionalGeneration.from_pretrained(model_name, cache_dir=cache)

    inputs  = processor(text=[prompt], padding=True, return_tensors="pt")
    tokens  = duration * model.config.audio_encoder.frame_rate

    with torch.no_grad():
        audio = model.generate(**inputs, max_new_tokens=int(tokens))

    audio_np = audio[0, 0].cpu().numpy()
    sr       = model.config.audio_encoder.sampling_rate

    os.makedirs(os.path.dirname(output_path), exist_ok=True)
    scipy.io.wavfile.write(output_path, sr, audio_np)

    print(json.dumps({"path": output_path}))

if __name__ == "__main__":
    main()
