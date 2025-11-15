FROM ubuntu:latest
LABEL authors="mtrun"

ENTRYPOINT ["top", "-b"]