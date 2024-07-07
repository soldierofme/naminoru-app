# docker/8.1/Dockerfile

FROM laravelphp/sail:latest

# Install Python3 and pip
RUN apt-get update && \
    apt-get install -y python3 python3-pip && \
    pip3 install pandas scikit-learn

# Create sail user with same UID and GID as the host user
ARG WWWGROUP
ARG WWWUSER
RUN groupadd -g ${WWWGROUP} sail && \
    useradd -u ${WWWUSER} -g sail -m sail

# Switch to sail user
USER sail

# Other necessary settings can be added here
