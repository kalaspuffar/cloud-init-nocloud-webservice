# cloud-init-nocloud-webservice

Small webservice to handle multiple UUID configurations.

This service need to be installed on a Apache server with support for .htaccess files in order to get the right URLs sending information.

## Start a cloud init image

First we download a cloud image from Debian
```bash
wget https://cloud.debian.org/images/cloud/trixie/20250911-2232/debian-13-genericcloud-amd64-20250911-2232.qcow2
```

Setup the possibility to mount the image locally
```bash
sudo modprobe nbd max_part=8
sudo qemu-nbd --connect=/dev/nbd0 [cloud_image_file]
sudo mount /dev/nbd0p1 /mnt/
```

Then we edit a new file with our datasource configuration
```bash
sudo vi /mnt/etc/cloud/cloud.cfg.d/06_datasource.cfg
```

We add a address to our service url
```yaml
datasource:
  NoCloud:
    seedfrom: http://[service.server]/__dmi.system-uuid__/
```

Then we unmount and disconnect from the image.

```bash
sudo umount /mnt
sudo qemu-nbd --disconnect /dev/nbd0
```

Lastly we can create a new server on our libvirt installation with the UUID from our service interface.
```bash
virt-install --name [name_of_service] --memory 4096 --noreboot --os-variant detect=on,name=debian11 --disk=size=10,backing_store="[cloud_image_file]" --boot "hd,menu=on" --import --noautoconsole --network bridge=br0 --metadata=uuid=[uuid_from_service_interface]
```