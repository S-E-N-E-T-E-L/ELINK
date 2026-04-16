#!/usr/bin/env python3
"""
Elink RAG GUI Launcher
Simple script to launch the RAG testing interface
"""

import subprocess
import sys
import os

def main():
    """Launch RAG GUI"""
    print("🚀 Launching Elink RAG GUI...")
    print("=" * 50)
    
    # Check if we're in the right directory
    if not os.path.exists("rag_gui.py"):
        print("❌ Error: rag_gui.py not found in current directory!")
        print("Please run this script from the Elink Backend directory.")
        return 1
    
    try:
        # Launch the GUI
        subprocess.run([sys.executable, "rag_gui.py"], check=True)
        print("✅ RAG GUI closed successfully")
        return 0
    except subprocess.CalledProcessError as e:
        print(f"❌ Error running GUI: {e}")
        return 1
    except KeyboardInterrupt:
        print("\n👋 GUI closed by user")
        return 0
    except Exception as e:
        print(f"❌ Unexpected error: {e}")
        return 1

if __name__ == "__main__":
    sys.exit(main())
