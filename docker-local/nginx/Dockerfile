FROM nginx:stable

RUN apt-get update

COPY conf.d/default.conf.template /etc/nginx/conf.d/default.conf
COPY proxy_params /etc/nginx/proxy_params
