#!/usr/bin/env python3

import sys
import json
import base64
import warnings
warnings.filterwarnings("ignore")

def main():
    args       = json.loads(base64.b64decode(sys.argv[1]))
    image_path = args.get("image_path", "")

    import os
    from transformers import AutoImageProcessor, EfficientNetForImageClassification
    from PIL import Image

    cache      = os.environ.get("HF_HUB_CACHE", "/opt/models/hub")
    model_name = "google/efficientnet-b0"

    processor = AutoImageProcessor.from_pretrained(model_name, cache_dir=cache)
    model     = EfficientNetForImageClassification.from_pretrained(model_name, cache_dir=cache)

    image  = Image.open(image_path).convert("RGB")
    inputs = processor(images=image, return_tensors="pt")

    import torch
    with torch.no_grad():
        logits = model(**inputs).logits

    top5 = torch.topk(logits, 5)
    labels = [
        {"label": model.config.id2label[idx.item()], "score": round(score.item(), 4)}
        for score, idx in zip(top5.values[0], top5.indices[0])
    ]

    print(json.dumps({"labels": labels}))

if __name__ == "__main__":
    main()
