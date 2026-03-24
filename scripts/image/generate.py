#!/usr/bin/env python3

import sys
import json
import base64
import warnings
warnings.filterwarnings("ignore")

def main():
    args        = json.loads(base64.b64decode(sys.argv[1]))
    prompt      = args.get("prompt", "")
    output_path = args.get("output_path", "/tmp/image.png")
    steps       = int(args.get("steps", 12))

    import os
    from diffusers import AmusedPipeline

    cache = os.environ.get("HF_HUB_CACHE", "/opt/models/hub")
    pipe  = AmusedPipeline.from_pretrained("amused/amused-256", cache_dir=cache)

    image = pipe(prompt, num_inference_steps=steps).images[0]

    os.makedirs(os.path.dirname(output_path), exist_ok=True)
    image.save(output_path)

    print(json.dumps({"path": output_path}))

if __name__ == "__main__":
    main()
